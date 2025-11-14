<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use App\Models\DriverSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SubscriptionController extends Controller
{
    public function get_subscription_plans()
    {
        try {
            \$plans = SubscriptionPlan::where('is_active', true)->get();
            return response()->json(\$plans, 200);
        } catch (\Exception \$e) {
            return response()->json([], 200);
        }
    }

    public function subscribe(Request \$request)
    {
        \$validator = Validator::make(\$request->all(), [
            'plan_id' => 'required|exists:subscription_plans,id',
        ]);

        if (\$validator->fails()) {
            return response()->json(['errors' => \$validator->errors()], 403);
        }

        \$plan = SubscriptionPlan::find(\$request->plan_id);

        \$subscription = DriverSubscription::updateOrCreate(
            ['delivery_man_id' => \$request->user()->id],
            [
                'subscription_plan_id' => \$plan->id,
                'start_date' => now(),
                'end_date' => now()->addDays(\$plan->duration_days),
                'is_active' => true,
            ]
        );

        return response()->json(['message' => 'Subscribed successfully', 'subscription' => \$subscription], 200);
    }

    public function get_my_subscription(Request \$request)
    {
        \$subscription = DriverSubscription::with('subscriptionPlan')
            ->where('delivery_man_id', \$request->user()->id)
            ->where('is_active', true)
            ->first();

        if (\$subscription) {
            return response()->json(\$subscription, 200);
        }

        return response()->json(['message' => 'No active subscription found'], 404);
    }

    public function cancel_subscription(Request \$request)
    {
        \$subscription = DriverSubscription::where('delivery_man_id', \$request->user()->id)
            ->where('is_active', true)
            ->first();

        if (\$subscription) {
            \$subscription->update(['is_active' => false]);
            return response()->json(['message' => 'Subscription cancelled successfully'], 200);
        }

        return response()->json(['message' => 'No active subscription found'], 404);
    }
}
