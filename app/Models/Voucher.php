<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $fillable = [
        'voucher_number',
        'recipient_name',
        'storekeeper_name',
        'recipient_sig',
        'items'
    ];

    // لتحويل الـ JSON تلقائياً إلى مصفوفة عند استدعائها
    protected $casts = [
        'items' => 'array',
    ];
}