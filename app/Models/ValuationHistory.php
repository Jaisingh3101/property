<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ValuationHistory extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $casts = [
        'data' => 'array',
        'amount' => 'decimal:2',
    ];

    public function lead()
    {
        return $this->belongsTo(ValuationLead::class, 'lead_id');
    }
}
