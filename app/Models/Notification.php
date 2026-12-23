<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $primaryKey = 'notification_id';

     public $timestamps = false;
      protected $fillable = [
        'user_id',
        'project_id',
        'notification_title',
        'notification_message',
        'notification_type',
        'notification_type',
        'is_read',
      ];

      protected function casts():array {
        return [
            'date_created'=> 'datetime'
        ];
      }
}
