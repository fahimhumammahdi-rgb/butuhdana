<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'loan_application_id',
        'user_id',
        'nomor_cicilan',
        'jumlah_bayar',
        'sisa_hutang',
        'status',
    ];

    public function loan()
    {
        return $this->belongsTo(LoanApplication::class, 'loan_application_id');
    }
}