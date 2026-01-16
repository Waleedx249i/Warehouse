<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'name',
        'type',
        'description',
        'quantity',
    ];
    public function batches()
    {
        return $this->hasMany(ItemBatch::class);
    }
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
    

}
