<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FranchiseRetailManagerDiary extends Model
{
    protected $table = 'b0038_diary';

    protected $fillable = ['entry_title', 'happened_at', 'location_name', 'closed_flag', 'witness_name', 'public_flag'];

    protected $casts = ['happened_at' => 'datetime', 'closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}
