<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerPropertyDiary extends Model
{
    protected $table = 'b0448_diary';

    protected $fillable = ['entry_title', 'happened_on', 'happened_at', 'severity', 'cost_impact', 'next_step'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime', 'cost_impact' => 'decimal:2'];
}
