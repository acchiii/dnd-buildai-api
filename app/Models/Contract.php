<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    //
    protected $table = 'contracts';
    protected $primaryKey = 'contract_id';
    
    public $timestamps = false;

    protected $fillable = [
        'quotation_id',
        'contract_terms',
        'contract_status',
        'date_signed',
    ];
}
