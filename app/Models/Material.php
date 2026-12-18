<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    //
    protected $table = 'materials';
    protected $primaryKey = 'material_id';

    public $timestamps = false;

    protected $fillable = [
        'supplier_id',
        'material_name',
        'category',
        'description',
        'specification',
        'unit',
        'unit_price',
        'availability',
    ];

    protected function casts(): array {
        return [
            'date_updated' => 'datetime'
        ];
    }
}
