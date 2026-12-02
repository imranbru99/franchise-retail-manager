<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FranchiseRetailManagerParty extends Model
{
    protected $table = 'b0038_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'preferred_aisle', 'account_note', 'handler_name'];

    protected $casts = [];
}
