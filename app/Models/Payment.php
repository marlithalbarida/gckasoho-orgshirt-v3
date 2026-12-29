<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $guarded = []; // Pinapayagan ang lahat ng fields para ma-save

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}