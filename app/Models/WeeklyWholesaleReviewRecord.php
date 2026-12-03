<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyWholesaleReviewRecord extends Model
{
    protected $table = 'b0799_record';

    protected $fillable = ['order_no', 'account_name', 'priority_band', 'approved_flag', 'external_ref', 'renewal_on'];

    protected $casts = ['approved_flag' => 'boolean', 'renewal_on' => 'date'];
}
