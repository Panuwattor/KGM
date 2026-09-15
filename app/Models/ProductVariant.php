<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id', 'color_id', 'size', 'sku', 'price_adjustment', 'stock_quantity', 'low_stock_threshold', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean', 'price_adjustment' => 'decimal:2'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function color()
    {
        return $this->belongsTo(ProductColor::class, 'color_id');
    }

    /** ป้ายกำกับตัวเลือก: รวมสี + ไซซ์ เช่น "แดง / M" (ใช้ทั้งในตะกร้าและบันทึกลงออเดอร์) */
    public function getLabelAttribute(): string
    {
        $colorName = $this->relationLoaded('color') ? $this->color?->name : $this->color()->value('name');
        $parts = array_filter([$colorName, $this->size]);
        return implode(' / ', $parts);
    }

    public function isLowStock(): bool
    {
        return $this->is_active && $this->stock_quantity <= $this->low_stock_threshold;
    }
}
