<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'sale_id',
        'amount',
        'payment_date',
        'method',
        'bank_transaction_id',
        'notes',
    ];
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }
    
}
