<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalAutoRecord extends Model
{
    protected $table = 'b0756_record';

    protected $fillable = ['job_card', 'plate_no', 'due_on', 'location_name', 'external_ref', 'renewal_on'];

    protected $casts = ['due_on' => 'date', 'renewal_on' => 'date'];
}
