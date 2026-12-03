<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalAutoParty extends Model
{
    protected $table = 'b0756_party';

    protected $fillable = ['account_name', 'contact_name', 'due_on', 'handler_name', 'window_start', 'tax_amount'];

    protected $casts = ['due_on' => 'date', 'window_start' => 'datetime', 'tax_amount' => 'decimal:2'];
}
