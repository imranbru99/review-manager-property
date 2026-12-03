<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerPropertyCrew extends Model
{
    protected $table = 'b0448_crew';

    protected $fillable = ['station_name', 'skill_name', 'overtime_ok', 'badge_code', 'emergency_name', 'language_name'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
