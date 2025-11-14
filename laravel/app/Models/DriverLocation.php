<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DriverLocation extends Model
{
    use HasFactory;

    protected \$fillable = [
        'delivery_man_id',
        'latitude',
        'longitude',
    ];

    public function deliveryMan()
    {
        return \$this->belongsTo(DeliveryMan::class);
    }
}
