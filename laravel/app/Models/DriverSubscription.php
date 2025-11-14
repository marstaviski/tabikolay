<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DriverSubscription extends Model
{
    use HasFactory;

    protected \$fillable = [
        'delivery_man_id',
        'subscription_plan_id',
        'start_date',
        'end_date',
        'is_active',
    ];

    public function deliveryMan()
    {
        return \$this->belongsTo(DeliveryMan::class);
    }

    public function subscriptionPlan()
    {
        return \$this->belongsTo(SubscriptionPlan::class);
    }
}
