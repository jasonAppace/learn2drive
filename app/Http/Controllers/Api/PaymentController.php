<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Stripe\PaymentIntent;
use Stripe\Stripe;


class PaymentController extends Controller
{
    public function createPaymentIntent(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'booking_id' => 'required|exists:bookings,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()->all(),
            ], 422);
        }

        try {
            $user = auth()->user();
            $booking = Booking::with('bookingPayments')->findOrFail($request->booking_id);

            $finalAmount = floatval($booking->bookingPayments->amount ?? 0);

            if ($finalAmount <= 0) {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid booking amount',
                ], 400);
            }

            $finalAmountInCents = intval($finalAmount * 100);
            Stripe::setApiKey(env('STRIPE_SECRET'));
            $paymentIntent = PaymentIntent::create([
                'amount' => $finalAmountInCents,
                'currency' => 'usd',
                'metadata' => [
                    'user_id' => $user->id,
                    'booking_id' => $booking->id,
                ],
            ]);

            return response()->json([
                'status' => true,
                'client_secret' => $paymentIntent->client_secret,
                'payment_intent_id' => $paymentIntent->id,
            ], 200);

        } catch (\Exception $ex) {
            return response()->json([
                'status' => false,
                'message' => 'Server error',
                'errors' => [$ex->getMessage()],
            ], 500);
        }
    }

    public function paymentConfirmation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'payment_intent_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()->all(),
            ], 422);
        }

        try {

            $paymentIntentId = $request->input('payment_intent_id');
            Stripe::setApiKey(env('STRIPE_SECRET'));
            $paymentIntent = PaymentIntent::retrieve($paymentIntentId);
            $status = $this->mapPaymentIntentStatusToDatabaseStatus($paymentIntent->status);

            $payment = Payment::updateOrCreate(
                ['stripe_payment_intent_id' => $paymentIntent->id],
                [
                    'user_id' => $paymentIntent->metadata->user_id,
                    'booking_id' => $paymentIntent->metadata->booking_id,
                    'amount' => $paymentIntent->amount / 100,
                    'status' => $status,
                ]
            );

            return response()->json([
                'status' => true,
                'message' => 'Payment status updated',
                'payment' => $payment,
            ], 200);

        } catch (\Exception $ex) {
            return response()->json([
                'status' => false,
                'message' => 'Server error',
                'errors' => [$ex->getMessage()],
            ], 500);
        }
    }

    private function mapPaymentIntentStatusToDatabaseStatus($stripeStatus)
    {
        switch ($stripeStatus) {
            case 'succeeded':
                return 'paid';
            case 'requires_payment_method':
            case 'requires_confirmation':
            case 'requires_action':
                return 'unpaid';
            case 'canceled':
            case 'requires_capture':
                return 'failed';
            default:
                return 'failed';
        }
    }
}
