<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use App\Models\User;
use App\Models\Service;
use App\Mail\PaymentSuccessMail;
use Illuminate\Support\Facades\Mail;
class PaymentController extends Controller
{
    // Payment Page
    public function index($userId)
    {
        $user = User::findOrFail($userId);
        return view('payment', compact('user'));
    }

    // Create Stripe Session
    // public function createSession(Request $request)
    // {

    //     // $services = Service::whereIn('id', $request->services)->get();

    //     // $total = $services->sum('price');
    //      $serviceTotal = session('service_total', 0);

    //     Stripe::setApiKey(env('STRIPE_SECRET'));
    //     // foreach ($services as $service) {
    //         $lineItems[] = [
    //             'price_data' => [
    //                 'currency' => 'cad',
    //                 'product_data' => [
    //                     'name' => 'Provider Registration',
    //                 ],
    //                 'unit_amount' => $serviceTotal * 100,
    //             ],
    //             'quantity' => 1,
    //         ];
    //     // }

    //     $session = Session::create([
    //         'payment_method_types' => ['card'],
    //         'line_items' =>  $lineItems,
    //         'mode' => 'payment',

    //         'success_url' => url('/success'),
    //         'cancel_url' => url('/cancel'),

    //         'metadata' => [
    //             'user_id' => $request->user_id
    //         ],
    //     ]);

    //     return response()->json(['id' => $session->id]);
    // }


    public function createSession(Request $request)
{
    Stripe::setApiKey(env('STRIPE_SECRET'));

    // ✅ Get values
    $serviceTotal = session('service_total', 0);
    $plan = $request->plan ?? 'free';

    // ✅ Plan pricing
    $planPrice = ($plan === 'paid') ? 49 : 0;

    // ✅ Final amount
    // $finalAmount = $serviceTotal + $planPrice;

    // ❗ Safety check
    if ($finalAmount <= 0) {
        return response()->json(['error' => 'Invalid amount'], 400);
    }

    $lineItems = [[
        'price_data' => [
            'currency' => 'cad',
            'product_data' => [
                'name' => 'Provider Registration + Plan',
            ],
            'unit_amount' => $serviceTotal * 100,
        ],
        'quantity' => 1,
    ]];

    $session = Session::create([
        'payment_method_types' => ['card'],
        'line_items' => $lineItems,
        'mode' => 'payment',

        'success_url' => url('/success'),
        'cancel_url' => url('/cancel'),

        'metadata' => [
            'user_id' => $request->user_id,
            'plan' => $plan,
            'amount' => $serviceTotal
        ],
    ]);

    return response()->json(['id' => $session->id]);
}
    // Webhook (MOST IMPORTANT)
    public function webhook(Request $request)
    {
        \Log::info('Webhook hit');
\Log::info($request->all());
        $endpoint_secret = env('STRIPE_WEBHOOK_SECRET');

        $payload = $request->getContent();
        $sig_header = $request->header('Stripe-Signature');

        try {
            $event = \Stripe\Webhook::constructEvent(
                $payload, $sig_header, $endpoint_secret
            );
        } catch (\Exception $e) {
            return response('Invalid', 400);
        }

        // ✅ PAYMENT SUCCESS
        if ($event->type == 'checkout.session.completed') {

            $session = $event->data->object;

           $userId = $session->metadata->user_id ?? null;

\Log::info('User ID from metadata:', [$userId]);

$user = User::find($userId);

if (!$user) {
    \Log::error('User NOT FOUND');
} else {
    $user->update([
        'plan' => 'paid',
        'is_paid' => 1
    ]);

    \Log::info('User updated to PAID');
    // ✅ SEND EMAIL
        Mail::to($user->email)->send(new PaymentSuccessMail($user));

        \Log::info('Payment success email sent');
}
        }

        return response('Webhook handled', 200);
    }
}