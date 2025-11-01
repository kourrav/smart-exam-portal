<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Stripe\Stripe;
use Stripe\Checkout\Session as CheckoutSession;

class CheckoutController extends Controller
{

    public function showPurchaseOptions(Course $course)
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to purchase.');
        }

        // Prevent repurchase
        $already = $user->courses()->where('courses.id', $course->id)->exists();
        if ($already) {
            return redirect()->route('student.my-courses')->with('info', 'You already purchased this course.');
        }

        return view('frontend.student.courses.purchase', compact('course'));
    }


    // Dummy payment endpoint: creates a paid purchase and grants access
    public function dummyPay(Request $request, Course $course)
    {
        $user = $request->user();
        if (! $user) {
            return redirect()->route('student.login')->with('error', 'Please login to purchase.');
        }

        // Simple validation
        if ($course->price <= 0) {
            return redirect()->back()->with('error', 'Invalid course price.');
        }

         // Prevent repurchase: if user already has course via pivot or has paid purchase
        $already = $user->courses()->where('courses.id', $course->id)->exists()
         || Purchase::where('user_id', $user->id)->where('course_id', $course->id)->where('status', 'paid')->exists();

        if ($already) {
            return response()->json(['message' => 'You already own this course'], 409);
        }

        // Create purchase
        $purchase = Purchase::create([
            'order_no' => 'PCH-' . now()->format('YmdHis') . '-' . rand(100, 999),
            'user_id' => $user->id,
            'course_id' => $course->id,
            'amount' => $course->price,
            'currency' => 'USD',
            'payment_method' => 'dummy',
            'payment_id' => 'DUMMY-' . Str::random(8),
            'status' => 'paid',
            'payment_meta' => json_encode(['dummy' => true]),
            'paid_at' => now(),
        ]);

        // Grant access: attach to pivot course_student (users->courses relation)
        if (method_exists($user, 'courses')) {
            $user->courses()->syncWithoutDetaching([$course->id]);
        }

        return redirect()->route('student.purchases.index')->with('success', 'Payment successful. Course added to your account.');
    }

    // Placeholder for Stripe implementation later
    // Create Stripe Checkout session and create a pending Purchase record
    public function createStripeSessionOLD(Request $request, Course $course)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Authentication required'], 401);
        }

        if ($course->price <= 0) {
            return response()->json(['message' => 'Invalid course price'], 400);
        }

        // ✅ Prevent repurchase or multiple pending entries
        $existing = Purchase::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->whereIn('status', ['pending', 'paid'])
            ->first();

        if ($existing) {
            if ($existing->status === 'paid') {
                return response()->json(['message' => 'You already own this course'], 409);
            }

            // Reuse same session if still pending
            if (!empty($existing->payment_meta['stripe_session_url'])) {
                return response()->json(['url' => $existing->payment_meta['stripe_session_url']]);
            }
        } else {
            // Create new purchase if no pending one
            $existing = Purchase::create([
                'order_no' => 'PCH-' . now()->format('YmdHis') . '-' . rand(100, 999),
                'user_id' => $user->id,
                'course_id' => $course->id,
                'amount' => $course->price,
                'currency' => config('currency.code', 'INR'),
                'payment_method' => 'stripe',
                'status' => 'pending',
            ]);
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        $session = CheckoutSession::create([
            'payment_method_types' => ['card'],
            'customer_email' => $user->email,
            'line_items' => [[
                'price_data' => [
                    'currency' => strtolower($existing->currency ?? 'inr'),
                    'product_data' => ['name' => $course->title],
                    'unit_amount' => (int)round($existing->amount * 100),
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('student.my-purchases') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('courses.show', $course->slug),
            'metadata' => [
                'purchase_id' => $existing->id,
                'user_id' => $user->id,
                'course_id' => $course->id,
            ],
        ]);

        // ✅ Save Stripe URL + session ID for re-use
        $existing->update([
            'payment_id' => $session->id,
            'payment_meta' => [
                'stripe_session_url' => $session->url,
                'stripe_session_id' => $session->id,
            ],
        ]);

        return response()->json(['url' => $session->url]);
    }

    /**
 * Create or reuse a pending Purchase and redirect the browser to Stripe Checkout
 * (server-side redirect to avoid CSP/inline script issues).
 */
    public function createStripeSessionRedirect(Request $request, Course $course)
    {
        $user = $request->user();
        if (! $user) {
            return redirect()->route('student.login')->with('error', 'Please login to purchase.');
        }

        if ($course->price <= 0) {
            return redirect()->back()->with('error', 'Invalid course price.');
        }

        // Reuse existing pending or paid purchase
        $purchase = Purchase::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->whereIn('status', ['pending', 'paid'])
            ->latest()
            ->first();

        if ($purchase && $purchase->status === 'paid') {
            return redirect()->route('student.my-purchases')->with('info', 'You already own this course.');
        }

        if (! $purchase) {
            $purchase = Purchase::create([
                'order_no'       => 'PCH-' . now()->format('YmdHis') . '-' . rand(100, 999),
                'user_id'        => $user->id,
                'course_id'      => $course->id,
                'amount'         => $course->price,
                'currency'       => 'INR',
                'payment_method' => 'stripe',
                'status'         => 'pending',
            ]);
        }

        \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

        // 🧾 Required for Indian Export Transactions
        $customerData = [
            'name' => $user->name ?? 'Student User',
            'email' => $user->email,
            'address' => [
                'line1' => $user->address_line1 ?? 'N/A',
                'city' => $user->city ?? 'N/A',
                'state' => $user->state ?? 'N/A',
                'postal_code' => $user->postal_code ?? '000000',
                'country' => $user->country ?? 'IN',
            ],
        ];

        // Create or reuse Stripe customer
        $customer = \Stripe\Customer::create($customerData);

        // Create Checkout Session (India export-compliant)
        $session = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'customer' => $customer->id,
            'line_items' => [[
                'price_data' => [
                    'currency' => 'inr',
                    'product_data' => [
                        'name' => $course->title,
                        'description' => 'Online education service purchase - export transaction',
                    ],
                    'unit_amount' => (int) ($course->price * 100),
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('student.my-purchases.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'  => route('student.courses.purchase', $course->id),
            'metadata' => [
                'purchase_id' => $purchase->id,
                'user_id' => $user->id,
                'course_id' => $course->id,
                'export_purpose' => 'Online education service',
            ],
            // Optional: request billing address collection
            'billing_address_collection' => 'required',
        ]);

        // Save session data
        $purchase->update([
            'payment_id' => $session->id,
            'payment_meta' => [
                'stripe_session_id' => $session->id,
                'stripe_session_url' => $session->url,
                'customer_id' => $customer->id,
            ],
        ]);

        return redirect()->away($session->url);
    }



}
