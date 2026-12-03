<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerPropertyRecord extends Model
{
    protected $table = 'b0448_record';

    protected $fillable = ['property_code', 'address_line', 'available_on', 'property_note', 'viewing_on', 'sequence_no'];

    protected $casts = ['available_on' => 'date', 'viewing_on' => 'date'];
}
