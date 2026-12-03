<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyWholesaleReviewDiary extends Model
{
    protected $table = 'b0799_diary';

    protected $fillable = ['witness_name', 'minutes_spent', 'cost_impact', 'diary_note', 'happened_at', 'entry_body'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_at' => 'datetime'];
}
