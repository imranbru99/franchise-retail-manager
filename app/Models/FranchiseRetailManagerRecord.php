<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FranchiseRetailManagerRecord extends Model
{
    protected $table = 'b0038_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'sold_on', 'due_on', 'handler_name'];

    protected $casts = ['sold_on' => 'date', 'due_on' => 'date'];
}
