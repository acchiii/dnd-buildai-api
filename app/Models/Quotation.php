<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    //
    protected $table = 'quotations';
    protected $primaryKey = 'quotation_id';
    public $timestamps = false;

    protected $fillable = [
        'project_id',
        'quotation_number',
        'estimate_id',
        'labor_cost',
        'material_cost',
        'other_charges',
        'total_amount',
        'status',
    ];

    protected function casts(): array {
        return [
            'date_issued' => 'date'
        ];
    }

}
