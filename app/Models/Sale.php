<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'item_id',
        'quantity',
        'sold_by',
        'sale_date',
        'total_price',
        'payed_price',
        'customer_name',
        'notes',
        
    ];
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}