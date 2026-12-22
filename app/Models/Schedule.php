<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $primaryKey = 'schedule_id';
    public $timestamps = false;
    protected $fillable = [
        'project_id',
        'milestone',
        'start_date',
        'end_date',
    ];
}
