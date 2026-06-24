<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    public $timestamps = false;
    protected $primaryKey = 'warehouse_id';
    protected $fillable = ['name', 'address'];

    public function stockTransactions()
    {
        return $this->hasMany(StockTransaction::class, 'warehouse_id', 'warehouse_id');
    }
}