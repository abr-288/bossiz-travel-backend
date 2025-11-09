<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Booking;
use App\Models\EmailLog;
use App\Services\CinetPayService;
use App\Mail\PaymentConfirmation;
use App\Mail\BookingConfirmation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;

class PaymentController extends Controller
{
    private $cinetPayService;

    public function __construct(CinetPayService $cinetPayService)
    {
        $this->cinetPayService = $cinetPayService;
    }

    /**
     * Initialize payment
     */
    public function initialize(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'booking_id' => 'required|exists:bookings,id',
            'customer_name' => 'nullable|string',
            'customer_phone' => 'nullable|string',
            'customer_address' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $booking = Booking::where('user_id', auth()->id())
            ->find($request->booking_id);

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found'
            ], 404);
        }

        if ($booking->payment && $booking->payment->isCompleted()) {
            return response()->json([
                'success' => false,
                'message' => 'Booking already paid'
            ], 400);
        }

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'user_id' => auth()->id(),
            'amount' => $booking->total_price,
            'currency' => $booking->currency,
            'amount_usd' => $this->cinetPayService->convertCurrency($booking->total_price, $booking->currency, 'USD'),
            'amount_eur' => $this->cinetPayService->convertCurrency($booking->total_price, $booking->currency, 'EUR'),
            'status' => 'pending',
        ]);

        $customerData = [
            'name' => $request->customer_name ?? auth()->user()->name,
            'phone' => $request->customer_phone ?? auth()->user()->phone,
            'address' => $request->customer_address ?? '',
        ];

        $result = $this->cinetPayService->initializePayment($payment, $customerData);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => 'Payment initialized successfully',
                'payment' => $payment->fresh(),
                'payment_url' => $result['payment_url'],
                'payment_token' => $result['payment_token'],
            ]);
        }

        $payment->markAsFailed();

        return response()->json([
            'success' => false,
            'message' => $result['message'],
        ], 400);
    }

    /**
     * Check payment status
     */
    public function checkStatus($transactionId)
    {
        $payment = Payment::where('transaction_id', $transactionId)->first();

        if (!$payment) {
            return response()->json([
                'success' => false,
                'message' => 'Payment not found'
            ], 404);
        }

        $result = $this->cinetPayService->checkPaymentStatus($transactionId);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'status' => $result['status'],
                'payment' => $payment,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message'],
        ], 400);
    }

    /**
     * Handle CinetPay notification (webhook)
     */
    public function handleNotification(Request $request)
    {
        $result = $this->cinetPayService->handleNotification($request->all());

        if ($result['success'] && isset($result['payment'])) {
            $payment = $result['payment'];
            
            $this->generateReceipt($payment);

            $this->sendConfirmationEmails($payment);

            return response()->json([
                'success' => true,
                'message' => 'Payment processed successfully'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message'] ?? 'Payment processing failed'
        ], 400);
    }

    /**
     * Get user payments
     */
    public function index(Request $request)
    {
        $query = Payment::where('user_id', auth()->id())
            ->with('booking.bookable');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $payments = $query->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 20));

        return response()->json([
            'success' => true,
            'payments' => $payments,
        ]);
    }

    /**
     * Get payment details
     */
    public function show($id)
    {
        $payment = Payment::where('user_id', auth()->id())
            ->with('booking.bookable')
            ->find($id);

        if (!$payment) {
            return response()->json([
                'success' => false,
                'message' => 'Payment not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'payment' => $payment,
        ]);
    }

    /**
     * Generate PDF receipt
     */
    private function generateReceipt(Payment $payment)
    {
        $pdf = Pdf::loadView('receipts.payment', [
            'payment' => $payment,
            'booking' => $payment->booking,
            'user' => $payment->user,
        ]);

        $filename = 'receipt_' . $payment->transaction_id . '.pdf';
        $path = storage_path('app/public/receipts/' . $filename);
        
        $pdf->save($path);

        $payment->update(['receipt_path' => 'receipts/' . $filename]);
    }

    /**
     * Send confirmation emails
     */
    private function sendConfirmationEmails(Payment $payment)
    {
        try {
            Mail::to($payment->user->email)->send(new PaymentConfirmation($payment));
            EmailLog::create([
                'user_id' => $payment->user_id,
                'email_to' => $payment->user->email,
                'subject' => 'Payment Confirmation',
                'email_type' => 'payment_confirmation',
                'status' => 'sent',
            ]);

            Mail::to($payment->user->email)->send(new BookingConfirmation($payment->booking));
            EmailLog::create([
                'user_id' => $payment->user_id,
                'email_to' => $payment->user->email,
                'subject' => 'Booking Confirmation',
                'email_type' => 'booking_confirmation',
                'status' => 'sent',
            ]);
        } catch (\Exception $e) {
            EmailLog::create([
                'user_id' => $payment->user_id,
                'email_to' => $payment->user->email,
                'subject' => 'Payment/Booking Confirmation',
                'email_type' => 'confirmation',
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);
        }
    }
}
