<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgressLog extends Model
{
    protected $table = 'progress_logs';
    protected $primaryKey = 'log_id';
    public $timestamps = false;

    protected $fillable = [
        'project_id',
        'progress_notes',
        'percent_complete',
        'photo_path',
    ];

    protected function casts(): array {
        return [
            'date_logged' => 'date'
        ];
    }
}
