<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockTransaction extends Model
{

protected $casts = [
    'created_at' => 'datetime',
];

    public $timestamps = false;
    protected $primaryKey = 'stock_transaction_id';
    protected $fillable = [
        'product_id', 'user_id', 'warehouse_id',
        'type', 'quantity', 'notes'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id', 'warehouse_id');
    }
}

