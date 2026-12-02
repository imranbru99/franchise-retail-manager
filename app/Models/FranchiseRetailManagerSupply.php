<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FranchiseRetailManagerSupply extends Model
{
    protected $table = 'b0038_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'pack_qty', 'preferred', 'contract_until', 'tax_number'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
