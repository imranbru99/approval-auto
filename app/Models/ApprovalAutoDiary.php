<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalAutoDiary extends Model
{
    protected $table = 'b0756_diary';

    protected $fillable = ['owner_name', 'witness_name', 'cost_impact', 'public_flag', 'diary_note', 'happened_at'];

    protected $casts = ['cost_impact' => 'decimal:2', 'public_flag' => 'boolean', 'happened_at' => 'datetime'];
}
