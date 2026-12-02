<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FranchiseRetailManagerCrew extends Model
{
    protected $table = 'b0038_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hourly_rate', 'phone_no', 'active_crew', 'review_on'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean', 'review_on' => 'date'];
}
