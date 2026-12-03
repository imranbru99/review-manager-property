<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerPropertySupply extends Model
{
    protected $table = 'b0448_supply';

    protected $fillable = ['supplier_name', 'item_name', 'sku_code', 'last_cost', 'warehouse_name', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
