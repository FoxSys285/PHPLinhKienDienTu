<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\AuditLogService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->with('parent:id,name,slug')
            ->withCount(['children', 'products'])
            ->when($request->filled('q'), function (Builder $query) use ($request): void {
                $term = '%'.$request->string('q')->toString().'%';
                $query->where(function (Builder $query) use ($term): void {
                    $query->where('name', 'like', $term)
                        ->orWhere('description', 'like', $term);
                });
            })
            ->when($request->input('status') === 'active', fn (Builder $query) => $query->where('is_active', true))
            ->when($request->input('status') === 'inactive', fn (Builder $query) => $query->where('is_active', false))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.categories.index', ['categories' => $categories]);
    }

    public function create(): View
    {
        return view('admin.categories.form', [
            'category' => new Category,
            'icons' => Category::ICONS,
            'parents' => $this->parentOptions(),
        ]);
    }

    public function store(Request $request, AuditLogService $auditLogs): RedirectResponse
    {
        $data = $this->validatedData($request);

        DB::transaction(function () use ($data, $auditLogs, $request): void {
            $category = Category::query()->create($data);
            $auditLogs->record('category.created', $category, null, $category->only(['name', 'slug', 'icon', 'parent_id', 'is_active']), $request->user());
        });

        return redirect()->route('admin.categories.index')->with('success', 'Danh mục đã được tạo.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', [
            'category' => $category,
            'icons' => Category::ICONS,
            'parents' => $this->parentOptions($category),
        ]);
    }

    public function update(Request $request, Category $category, AuditLogService $auditLogs): RedirectResponse
    {
        $data = $this->validatedData($request, $category);
        $oldValues = $category->only(['name', 'slug', 'icon', 'parent_id', 'description', 'sort_order', 'is_active']);

        DB::transaction(function () use ($category, $data, $auditLogs, $oldValues, $request): void {
            $category->update($data);
            $auditLogs->record('category.updated', $category, $oldValues, $category->only(['name', 'slug', 'icon', 'parent_id', 'description', 'sort_order', 'is_active']), $request->user());
        });

        return redirect()->route('admin.categories.index')->with('success', 'Danh mục đã được cập nhật.');
    }

    public function destroy(Category $category, Request $request, AuditLogService $auditLogs): RedirectResponse
    {
        $deleted = DB::transaction(function () use ($category, $request, $auditLogs): bool {
            $lockedCategory = Category::query()->lockForUpdate()->findOrFail($category->getKey());

            if ($lockedCategory->children()->exists() || $lockedCategory->products()->exists()) {
                return false;
            }

            $auditLogs->record('category.deleted', $lockedCategory, $lockedCategory->only(['name', 'slug', 'icon', 'parent_id', 'description', 'sort_order', 'is_active']), null, $request->user());
            $lockedCategory->delete();

            return true;
        });

        if (! $deleted) {
            return back()->with('error', 'Không thể xóa danh mục đang có danh mục con hoặc sản phẩm. Hãy chuyển các dữ liệu này trước.');
        }

        return redirect()->route('admin.categories.index')->with('success', 'Danh mục đã được xóa.');
    }

    /**
     * @return array{
     *     name: string,
     *     slug: string,
     *     icon: string,
     *     parent_id: int|null,
     *     description: string|null,
     *     sort_order: int,
     *     is_active: bool
     * }
     */
    private function validatedData(Request $request, ?Category $category = null): array
    {
        $disallowedParentIds = $category
            ? [$category->getKey(), ...$this->descendantIds($category)]
            : [];

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'icon' => ['required', 'string', Rule::in(array_keys(Category::ICONS))],
            'parent_id' => ['nullable', 'integer', 'exists:categories,id', Rule::notIn($disallowedParentIds)],
            'description' => ['nullable', 'string', 'max:10000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'icon.required' => 'Vui lòng chọn biểu tượng cho danh mục.',
            'icon.in' => 'Biểu tượng danh mục không hợp lệ.',
            'parent_id.exists' => 'Danh mục cha không tồn tại.',
            'parent_id.not_in' => 'Không thể chọn chính danh mục hoặc danh mục con làm danh mục cha.',
        ]);

        $slug = $category?->slug ?? $this->uniqueSlug($data['name']);

        return [
            'name' => $data['name'],
            'slug' => $slug,
            'icon' => $data['icon'],
            'parent_id' => filled($data['parent_id'] ?? null) ? (int) $data['parent_id'] : null,
            'description' => $data['description'] ?? null,
            'sort_order' => (int) $data['sort_order'],
            'is_active' => $request->boolean('is_active'),
        ];
    }

    private function uniqueSlug(string $name): string
    {
        $baseSlug = Str::slug($name);

        if ($baseSlug === '') {
            throw ValidationException::withMessages([
                'name' => 'Tên danh mục cần có chữ cái hoặc chữ số để tạo đường dẫn.',
            ]);
        }

        $slug = $baseSlug;
        $suffix = 2;

        while (Category::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    /** @return Collection<int, Category> */
    private function parentOptions(?Category $category = null): Collection
    {
        $query = Category::query()
            ->with('parent:id,name,slug')
            ->orderBy('sort_order')
            ->orderBy('name');

        if ($category) {
            $query->whereNotIn('id', [$category->getKey(), ...$this->descendantIds($category)]);
        }

        return $query->get();
    }

    /** @return array<int, int> */
    private function descendantIds(Category $category): array
    {
        $visitedIds = [$category->getKey()];
        $parentIds = $visitedIds;
        $descendantIds = [];

        while ($parentIds !== []) {
            $childIds = Category::query()
                ->whereIn('parent_id', $parentIds)
                ->pluck('id')
                ->map(static fn ($id): int => (int) $id)
                ->all();
            $parentIds = array_values(array_diff($childIds, $visitedIds));

            if ($parentIds !== []) {
                $descendantIds = [...$descendantIds, ...$parentIds];
                $visitedIds = [...$visitedIds, ...$parentIds];
            }
        }

        return $descendantIds;
    }
}
