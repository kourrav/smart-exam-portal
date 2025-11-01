<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Purchase;
use App\Models\Course;
use Illuminate\Support\Facades\Log;
use Stripe\Stripe;
use Stripe\Webhook;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $endpointSecret = config('services.stripe.webhook_secret');

        try {
            Stripe::setApiKey(config('services.stripe.secret'));
            $event = Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
        } catch (\UnexpectedValueException $e) {
            return response('Invalid payload', 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            return response('Invalid signature', 400);
        }

        // Handle successful payment
        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;

            $purchaseId = $session->metadata->purchase_id ?? null;
            $paymentId = $session->payment_intent ?? null;

            if ($purchaseId) {
                $purchase = Purchase::find($purchaseId);
                if ($purchase && $purchase->status !== 'paid') {
                    $purchase->update([
                        'status' => 'paid',
                        'payment_id' => $paymentId,
                        'paid_at' => now(),
                    ]);

                    // enroll student to course
                    $course = $purchase->course;
                    if ($course && !$purchase->user->courses->contains($course->id)) {
                        $purchase->user->courses()->attach($course->id, ['enrolled_at' => now()]);
                    }
                }
            }
        }

        return response('Webhook handled', 200);
    }
}
