<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyJob extends Model
{
    protected $table = 'daily_jobs';
    protected $primaryKey = 'id_daily_job';
    public $guarded = ['id_daily_job'];
}
