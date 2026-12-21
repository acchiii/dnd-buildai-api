<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estimate extends Model
{
    //
    protected $table = 'estimates';
    protected $primaryKey = 'estimate_id';

    public $timestamps = false;

    protected $fillable = [
        'project_id',
        'materials_list',
        'estimated_cost',
    ];

    public function casts(): array{
        return [
            'date_added' => 'datetime'
        ];
    }
}
