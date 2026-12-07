<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->foreignId('manufacturer_id')->nullable()->after('category_id')->constrained()->nullOnDelete();
        });

        $manufacturerNames = DB::table('products')
            ->whereNotNull('brand')
            ->distinct()
            ->pluck('brand')
            ->map(static fn (string $name): string => trim($name))
            ->filter()
            ->unique(static fn (string $name): string => mb_strtolower($name))
            ->values();

        foreach ($manufacturerNames as $name) {
            $manufacturerId = DB::table('manufacturers')->where('name', $name)->value('id');

            if (! $manufacturerId) {
                $manufacturerId = DB::table('manufacturers')->insertGetId([
                    'name' => $name,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('products')->whereRaw('TRIM(brand) = ?', [$name])->update(['manufacturer_id' => $manufacturerId]);
        }

        Schema::table('products', function (Blueprint $table): void {
            $table->dropIndex('products_brand_index');
            $table->dropColumn('brand');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->string('brand')->nullable()->after('slug')->index();
        });

        DB::table('manufacturers')->orderBy('id')->get(['id', 'name'])->each(static function (object $manufacturer): void {
            DB::table('products')->where('manufacturer_id', $manufacturer->id)->update(['brand' => $manufacturer->name]);
        });

        Schema::table('products', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('manufacturer_id');
        });
    }
};
