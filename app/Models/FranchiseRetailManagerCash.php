<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FranchiseRetailManagerCash extends Model
{
    protected $table = 'b0038_cash';

    protected $fillable = ['money_title', 'payer_name', 'method_name', 'money_state', 'currency_code', 'approved_flag'];

    protected $casts = ['approved_flag' => 'boolean'];
}
