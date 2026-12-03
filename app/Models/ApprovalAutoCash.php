<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalAutoCash extends Model
{
    protected $table = 'b0756_cash';

    protected $fillable = ['currency_code', 'issued_on', 'due_on', 'net_amount', 'method_name', 'money_state'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'net_amount' => 'decimal:2'];
}
