<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockOpname extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'opname_number',
        'opname_date',
        'product_id',
        'user_id',
        'stock_before',
        'stock_after',
        'adjustment',
        'adjustment_type',
        'notes',
        'reason',
    ];

    protected $casts = [
        'opname_date' => 'date',
        'stock_before' => 'integer',
        'stock_after' => 'integer',
        'adjustment' => 'integer',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
