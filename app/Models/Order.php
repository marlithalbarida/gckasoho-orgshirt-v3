<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $guarded = []; // Pinapayagan ang lahat ng fields para ma-save

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function campaign()
    {
        return $this->belongsTo(ShirtCampaign::class, 'shirt_campaign_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}