<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Purchase;

class StudentPurchaseController extends Controller
{
    public function index()
    {
        $student = Auth::user();
        //$purchases = $student->purchases()->with('course.category')->latest()->paginate(10);
        $purchases = Purchase::with('course.category')
        ->where('user_id', $student->id)
        ->latest()
        ->paginate(10);

        return view('frontend.student.purchases.index', compact('purchases'));
    }

    public function show(\App\Models\Purchase $purchase)
    {
        $student = Auth::user();
        if ($purchase->user_id != $student->id) {
            abort(403);
        }
        $purchase->load('course.category');
        return view('frontend.student.purchases.show', compact('purchase'));
    }

    public function success(Request $request)
    {
        return view('frontend.student.purchases.success');
    }

    public function stripeSuccess(Request $request)
    {
        $sessionId = $request->query('session_id');

        if (!$sessionId) {
            return redirect()->route('student.my-purchases')->with('error', 'Missing session ID.');
        }

        try {
            \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

            // Retrieve session and payment details
            $session = \Stripe\Checkout\Session::retrieve($sessionId);
            $paymentIntent = \Stripe\PaymentIntent::retrieve($session->payment_intent);
            $metadata = $session->metadata ?? [];

            $purchaseId = $metadata['purchase_id'] ?? null;

            if (!$purchaseId) {
                return redirect()->route('student.my-purchases')->with('error', 'Invalid purchase data.');
            }

            $purchase = \App\Models\Purchase::find($purchaseId);
            if (! $purchase) {
                return redirect()->route('student.my-purchases')->with('error', 'Purchase not found.');
            }

            // ✅ Update only if not already marked as paid
            if ($purchase->status !== 'paid') {
                $purchase->update([
                    'status' => 'paid',
                    'payment_id' => $session->payment_intent,
                    'payment_meta' => json_encode([
                        'session_id' => $sessionId,
                        'stripe_status' => $session->payment_status,
                        'payment_intent' => $session->payment_intent,
                        'amount_total' => $session->amount_total,
                        'currency' => $session->currency,
                        'customer_email' => $session->customer_email,
                    ]),
                    'paid_at' => now(),
                ]);

                // ✅ Grant course access
                if ($purchase->user && $purchase->course_id) {
                    $purchase->user->courses()->syncWithoutDetaching([$purchase->course_id]);
                }
            }

            return view('frontend.student.purchases.success', [
                'purchase' => $purchase,
                'course' => $purchase->course,
                'paymentIntent' => $paymentIntent,
            ]);

        } catch (\Exception $e) {
            return redirect()->route('student.my-purchases')->with('error', 'Payment verification failed: ' . $e->getMessage());
        }
    }
}
