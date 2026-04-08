<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ValuationBankForm extends Model
{
    use HasFactory;
    protected $table = 'valuation_bank_forms';
    protected $guarded = [];
    protected $casts = [
        'fields' => 'array',
    ];

    public function bank()
    {
        return $this->belongsTo(ValuationBank::class, 'bank_id');
    }

    public function propertyType()
    {
        return $this->belongsTo(ValuationPropertyType::class, 'property_type_id');
    }
}
