<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyWholesaleReviewParty extends Model
{
    protected $table = 'b0799_party';

    protected $fillable = ['account_name', 'contact_name', 'channel_name', 'quantity_count', 'window_end', 'condition_note'];

    protected $casts = ['window_end' => 'datetime'];
}
