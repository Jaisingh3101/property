<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ValuationSubmission extends Model
{
    use HasFactory;
    protected $table = 'valuation_submissions';
    protected $guarded = [];
    protected $casts = [
        'data' => 'array',
    ];

    public function lead()
    {
        return $this->belongsTo(ValuationLead::class, 'lead_id');
    }
}
