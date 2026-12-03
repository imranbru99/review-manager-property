<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerPropertyParty extends Model
{
    protected $table = 'b0448_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'account_note', 'channel_name', 'condition_note'];

    protected $casts = ['credit_ok' => 'boolean'];
}
