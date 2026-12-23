<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    //
    protected $table = 'projects';
    protected $primaryKey = 'project_id';
    public $timestamps = false;

    protected $fillable = [
        'inquiry_id',
        'user_id',
        'details',
        'visualization_path',
        'project_status',
        // 'project_status',
        'date_started'
    ];

}
