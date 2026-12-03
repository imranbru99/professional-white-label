<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalWhiteLabelSupply extends Model
{
    protected $table = 'b0637_supply';

    protected $fillable = ['item_name', 'sku_code', 'last_cost', 'preferred', 'warehouse_name', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean'];
}
