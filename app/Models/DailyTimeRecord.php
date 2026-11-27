<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyTimeRecord extends Model
{
    public $timestamps = false;
    protected $fillable = ['user_id', 'date', 'time_in_am', 'time_out_am', 'time_in_pm', 'time_out_pm'];
}
