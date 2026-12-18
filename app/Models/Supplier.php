<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'suppliers';
    protected $primaryKey = 'supplier_id';

    public $timestamps = false;

    protected $fillable = [
        'supplier_name',
        'contact_number',
        'address'
    ];


    protected function casts(): array {
        return [
            'date_added' => 'datetime'
        ];
    }

    
}
