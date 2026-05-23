<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'name','sku','category_id','stock_qty','min_stock',
        'buying_price','selling_price','rack_location',
        'unit','photo','description','is_active',
    ];

    protected $casts = [
        'buying_price'  => 'decimal:2',
        'selling_price' => 'decimal:2',
        'is_active'     => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function isLowStock(): bool
    {
        return $this->stock_qty <= $this->min_stock;
    }

    public function assetValue(): float
    {
        return $this->stock_qty * $this->buying_price;
    }

    public static function generateSku(): string
    {
        $last = static::latest()->first();
        $num  = $last ? ((int) substr($last->sku, 4)) + 1 : 1;
        return 'SKU-' . str_pad($num, 5, '0', STR_PAD_LEFT);
    }
}