<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalAutoSupply extends Model
{
    protected $table = 'b0756_supply';

    protected $fillable = ['sku_code', 'pack_qty', 'next_delivery', 'min_order', 'supply_note', 'tax_number'];

    protected $casts = ['next_delivery' => 'date'];
}
