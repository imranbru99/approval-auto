<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalAutoCrew extends Model
{
    protected $table = 'b0756_crew';

    protected $fillable = ['badge_code', 'shift_name', 'hourly_rate', 'hired_on', 'active_crew', 'review_on'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'active_crew' => 'boolean', 'review_on' => 'date'];
}
