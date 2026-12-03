<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerPropertyCash extends Model
{
    protected $table = 'b0448_cash';

    protected $fillable = ['currency_code', 'approved_flag', 'money_note', 'paid_amount', 'method_name', 'chase_on'];

    protected $casts = ['approved_flag' => 'boolean', 'paid_amount' => 'decimal:2', 'chase_on' => 'date'];
}
