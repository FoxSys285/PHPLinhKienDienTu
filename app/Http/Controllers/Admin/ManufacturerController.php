<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Manufacturer;
use App\Models\Product;
use App\Services\AuditLogService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ManufacturerController extends Controller
{
    public function index(Request $request): View
    {
        $manufacturers = Manufacturer::query()
            ->withCount('products')
            ->when($request->filled('q'), function (Builder $query) use ($request): void {
                $term = '%'.$request->string('q')->toString().'%';
                $query->where(fn (Builder $query) => $query
                    ->where('name', 'like', $term)
                    ->orWhere('description', 'like', $term));
            })
            ->when($request->input('status') === 'active', fn (Builder $query) => $query->where('is_active', true))
            ->when($request->input('status') === 'inactive', fn (Builder $query) => $query->where('is_active', false))
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.manufacturers.index', ['manufacturers' => $manufacturers]);
    }

    public function create(): View
    {
        return view('admin.manufacturers.form', [
            'manufacturer' => new Manufacturer,
            'products' => $this->productOptions(),
            'selectedProductIds' => [],
        ]);
    }

    public function store(Request $request, AuditLogService $auditLogs): RedirectResponse
    {
        $data = $this->validatedData($request);
        $productIds = array_map('intval', $data['products'] ?? []);
        unset($data['products']);
        $data['is_active'] = $request->boolean('is_active');

        DB::transaction(function () use ($data, $productIds, $request, $auditLogs): void {
            $manufacturer = Manufacturer::query()->create($data);
            $this->saveProducts($manufacturer, $productIds);
            $auditLogs->record('manufacturer.created', $manufacturer, null, [
                ...$manufacturer->only(['name', 'description', 'is_active']),
                'product_ids' => $productIds,
            ], $request->user());
        });

        return redirect()->route('admin.manufacturers.index')->with('success', 'Nhà cung cấp đã được tạo.');
    }

    public function edit(Manufacturer $manufacturer): View
    {
        return view('admin.manufacturers.form', [
            'manufacturer' => $manufacturer,
            'products' => $this->productOptions(),
            'selectedProductIds' => $manufacturer->products()->pluck('id')->map(static fn ($id): int => (int) $id)->all(),
        ]);
    }

    public function update(Request $request, Manufacturer $manufacturer, AuditLogService $auditLogs): RedirectResponse
    {
        $data = $this->validatedData($request, $manufacturer);
        $productIds = array_map('intval', $data['products'] ?? []);
        unset($data['products']);
        $data['is_active'] = $request->boolean('is_active');
        $oldValues = [
            ...$manufacturer->only(['name', 'description', 'is_active']),
            'product_ids' => $manufacturer->products()->orderBy('id')->pluck('id')->map(static fn ($id): int => (int) $id)->all(),
        ];

        DB::transaction(function () use ($manufacturer, $data, $productIds, $oldValues, $request, $auditLogs): void {
            $manufacturer->update($data);
            $this->saveProducts($manufacturer, $productIds);
            $auditLogs->record('manufacturer.updated', $manufacturer, $oldValues, [
                ...$manufacturer->only(['name', 'description', 'is_active']),
                'product_ids' => $productIds,
            ], $request->user());
        });

        return redirect()->route('admin.manufacturers.index')->with('success', 'Nhà cung cấp đã được cập nhật.');
    }

    public function destroy(Manufacturer $manufacturer, Request $request, AuditLogService $auditLogs): RedirectResponse
    {
        $deleted = DB::transaction(function () use ($manufacturer, $request, $auditLogs): bool {
            $lockedManufacturer = Manufacturer::query()->lockForUpdate()->findOrFail($manufacturer->getKey());

            if ($lockedManufacturer->products()->exists()) {
                return false;
            }

            $auditLogs->record('manufacturer.deleted', $lockedManufacturer, $lockedManufacturer->only(['name', 'description', 'is_active']), null, $request->user());
            $lockedManufacturer->delete();

            return true;
        });

        if (! $deleted) {
            return back()->with('error', 'Không thể xóa nhà cung cấp đang được gắn với sản phẩm. Hãy gỡ các sản phẩm trước.');
        }

        return redirect()->route('admin.manufacturers.index')->with('success', 'Nhà cung cấp đã được xóa.');
    }

    /** @return array{name: string, description?: string|null, products?: array<int, int|string>, is_active?: bool} */
    private function validatedData(Request $request, ?Manufacturer $manufacturer = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('manufacturers', 'name')->ignore($manufacturer)],
            'description' => ['nullable', 'string', 'max:10000'],
            'products' => ['nullable', 'array', 'max:1000'],
            'products.*' => ['integer', 'distinct:strict', Rule::exists('products', 'id')],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.unique' => 'Tên nhà cung cấp này đã tồn tại.',
            'products.*.exists' => 'Một sản phẩm được chọn không còn tồn tại.',
        ]);
    }

    /** @return Collection<int, Product> */
    private function productOptions(): Collection
    {
        return Product::query()
            ->with('manufacturer:id,name')
            ->orderBy('name')
            ->orderBy('id')
            ->get(['id', 'sku', 'name', 'manufacturer_id']);
    }

    /** @param array<int, int> $productIds */
    private function saveProducts(Manufacturer $manufacturer, array $productIds): void
    {
        $productIds = array_values(array_unique($productIds));

        Product::query()
            ->where('manufacturer_id', $manufacturer->id)
            ->when($productIds !== [], fn (Builder $query) => $query->whereNotIn('id', $productIds))
            ->update(['manufacturer_id' => null, 'updated_at' => now()]);

        if ($productIds !== []) {
            Product::query()
                ->whereIn('id', $productIds)
                ->update(['manufacturer_id' => $manufacturer->id, 'updated_at' => now()]);
        }
    }
}
