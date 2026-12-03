<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyWholesaleReviewCrew extends Model
{
    protected $table = 'b0799_crew';

    protected $fillable = ['language_name', 'shift_name', 'hired_on', 'active_crew', 'review_on', 'crew_note'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean', 'review_on' => 'date'];
}
