<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = [
        'reference_no','item_id','user_id','type','qty',
        'stock_before','stock_after','price',
        'supplier','customer','notes','status',
        'approved_by','approved_at','transaction_date',
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'approved_at'      => 'datetime',
        'price'            => 'decimal:2',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public static function generateReference(): string
    {
        $prefix = 'TRX-' . date('Ymd') . '-';
        $last   = static::where('reference_no', 'like', $prefix . '%')->latest()->first();
        $num    = $last ? ((int) substr($last->reference_no, -4)) + 1 : 1;
        return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    public function typeBadge(): string
    {
        return match($this->type) {
            'in'         => '<span class="badge badge-success">Stock In</span>',
            'out'        => '<span class="badge badge-danger">Stock Out</span>',
            'adjustment' => '<span class="badge badge-warning">Adjustment</span>',
            'return_in'  => '<span class="badge badge-info">Return In</span>',
            'return_out' => '<span class="badge badge-secondary">Return Out</span>',
            default      => $this->type,
        };
    }
}