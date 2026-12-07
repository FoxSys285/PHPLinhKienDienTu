<?php

namespace App\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['parent_id', 'name', 'slug', 'icon', 'description', 'sort_order', 'is_active'])]
class Category extends Model
{
    public const ICONS = [
        'default' => 'Mặc định',
        'dien-tro' => 'Điện trở',
        'tu-dien' => 'Tụ điện',
        'ban-dan-ic' => 'Bán dẫn & IC',
        'vi-dieu-khien' => 'Vi điều khiển',
        'module-cam-bien' => 'Module cảm biến',
        'board-phat-trien' => 'Board phát triển',
        'dung-cu-phu-kien' => 'Dụng cụ & phụ kiện',
        'diode' => 'Diode',
        'transistor' => 'Transistor',
        'led' => 'LED',
        'cuon-cam' => 'Cuộn cảm',
        'relay' => 'Rơ le',
        'connector' => 'Đầu nối',
        'power' => 'Nguồn điện',
        'circuit' => 'Mạch điện',
        'antenna' => 'Ăng-ten',
        'multimeter' => 'Đồng hồ đo',
        'oscilloscope' => 'Máy hiện sóng',
        'crystal' => 'Thạch anh',
        'fuse' => 'Cầu chì',
        'motor' => 'Động cơ',
    ];

    /** @use HasFactory<CategoryFactory> */
    use HasFactory;

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
