<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    //
    protected $primaryKey = 'feedback_id';
    public $timestamps = false;

    protected $fillable = [
        'inquiry_id',
        'project_id',
        'user_id',
        'quotation_id',
        'quotation_type',
        'feedback_message',
    ];

    protected function casts(): array {
        return [
            'date_created' => 'datetime'
        ];
    }
}
