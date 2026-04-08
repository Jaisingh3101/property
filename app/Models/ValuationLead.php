<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ValuationLead extends Model
{
    use HasFactory;
    protected $table = 'valuation_leads';
    protected $guarded = [];
    protected $casts = [
        'data' => 'array'
    ];

    public function bank()
    {
        return $this->belongsTo(ValuationBank::class, 'bank_id');
    }

    public function propertyType()
    {
        return $this->belongsTo(ValuationPropertyType::class, 'property_type_id');
    }

    public function submission()
    {
        return $this->hasOne(ValuationSubmission::class, 'lead_id');
    }
}
