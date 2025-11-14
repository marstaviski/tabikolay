<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaxiCall extends Model
{
    use HasFactory;

    protected \$fillable = [
        'user_id',
        'delivery_man_id',
        'pickup_latitude',
        'pickup_longitude',
        'pickup_address',
        'destination_latitude',
        'destination_longitude',
        'destination_address',
        'status',
    ];

    public function user()
    {
        return \$this->belongsTo(User::class);
    }

    public function deliveryMan()
    {
        return \$this->belongsTo(DeliveryMan::class);
    }

    public function responses()
    {
        return \$this->hasMany(TaxiCallResponse::class);
    }
}
