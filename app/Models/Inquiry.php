<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $table = 'inquiries';
    protected $primaryKey = 'inquiry_id';
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'project_type',
        'description',
        'preferred_location',
        'room_photo_path',
        'status',
        'room_height',
        'room_width'
    ];

protected function casts(): array {
    return [
        'date_submitted' => 'datetime'
    ];
}
}