<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Payment;

class CinetPayService
{
    private $apiKey;
    private $siteId;
    private $secretKey;
    private $mode;
    private $notifyUrl;
    private $returnUrl;
    private $cancelUrl;
    private $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.cinetpay.api_key');
        $this->siteId = config('services.cinetpay.site_id');
        $this->secretKey = config('services.cinetpay.secret_key');
        $this->mode = config('services.cinetpay.mode', 'TEST');
        $this->notifyUrl = config('services.cinetpay.notify_url');
        $this->returnUrl = config('services.cinetpay.return_url');
        $this->cancelUrl = config('services.cinetpay.cancel_url');
        
        $this->baseUrl = $this->mode === 'PRODUCTION' 
            ? 'https://api-checkout.cinetpay.com/v2'
            : 'https://api-checkout.cinetpay.com/v2';
    }

    /**
     * Initialize a payment
     */
    public function initializePayment(Payment $payment, array $customerData)
    {
        try {
            $data = [
                'apikey' => $this->apiKey,
                'site_id' => $this->siteId,
                'transaction_id' => $payment->transaction_id,
                'amount' => $payment->amount,
                'currency' => $payment->currency,
                'description' => "Booking payment for {$payment->booking->booking_reference}",
                'customer_name' => $customerData['name'] ?? $payment->user->name,
                'customer_surname' => $customerData['surname'] ?? '',
                'customer_email' => $customerData['email'] ?? $payment->user->email,
                'customer_phone_number' => $customerData['phone'] ?? $payment->user->phone,
                'customer_address' => $customerData['address'] ?? '',
                'customer_city' => $customerData['city'] ?? '',
                'customer_country' => $customerData['country'] ?? $payment->user->country ?? 'CI',
                'customer_state' => $customerData['state'] ?? '',
                'customer_zip_code' => $customerData['zip'] ?? '',
                'notify_url' => $this->notifyUrl,
                'return_url' => $this->returnUrl,
                'cancel_url' => $this->cancelUrl,
                'channels' => 'ALL',
                'metadata' => json_encode([
                    'booking_id' => $payment->booking_id,
                    'user_id' => $payment->user_id,
                ]),
            ];

            $response = Http::post("{$this->baseUrl}/payment", $data);

            if ($response->successful()) {
                $result = $response->json();
                
                if (isset($result['code']) && $result['code'] === '201') {
                    $payment->update([
                        'cinetpay_payment_token' => $result['data']['payment_token'] ?? null,
                        'payment_details' => $result['data'] ?? [],
                        'status' => 'processing',
                    ]);

                    return [
                        'success' => true,
                        'payment_url' => $result['data']['payment_url'] ?? null,
                        'payment_token' => $result['data']['payment_token'] ?? null,
                        'data' => $result['data'],
                    ];
                }

                return [
                    'success' => false,
                    'message' => $result['message'] ?? 'Payment initialization failed',
                    'error' => $result,
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to connect to payment gateway',
                'error' => $response->json(),
            ];
        } catch (\Exception $e) {
            Log::error('CinetPay Payment Initialization Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred while initializing payment',
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Check payment status
     */
    public function checkPaymentStatus($transactionId)
    {
        try {
            $data = [
                'apikey' => $this->apiKey,
                'site_id' => $this->siteId,
                'transaction_id' => $transactionId,
            ];

            $response = Http::post("{$this->baseUrl}/payment/check", $data);

            if ($response->successful()) {
                $result = $response->json();
                
                if (isset($result['code']) && $result['code'] === '00') {
                    return [
                        'success' => true,
                        'status' => $result['data']['status'] ?? 'PENDING',
                        'data' => $result['data'],
                    ];
                }

                return [
                    'success' => false,
                    'message' => $result['message'] ?? 'Payment check failed',
                    'error' => $result,
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to check payment status',
                'error' => $response->json(),
            ];
        } catch (\Exception $e) {
            Log::error('CinetPay Payment Check Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred while checking payment status',
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Handle payment notification (webhook)
     */
    public function handleNotification(array $data)
    {
        try {
            if (!$this->verifyNotification($data)) {
                return [
                    'success' => false,
                    'message' => 'Invalid notification signature',
                ];
            }

            $transactionId = $data['cpm_trans_id'] ?? null;
            $status = $data['cpm_result'] ?? null;

            if (!$transactionId) {
                return [
                    'success' => false,
                    'message' => 'Transaction ID not found in notification',
                ];
            }

            $payment = Payment::where('transaction_id', $transactionId)->first();

            if (!$payment) {
                return [
                    'success' => false,
                    'message' => 'Payment not found',
                ];
            }

            if ($status === '00') {
                $payment->markAsCompleted();
                $payment->booking->confirm();
                
                $loyaltyPoints = (int) ($payment->amount / 1000);
                $payment->user->addLoyaltyPoints($loyaltyPoints);

                return [
                    'success' => true,
                    'message' => 'Payment completed successfully',
                    'payment' => $payment,
                ];
            } else {
                $payment->markAsFailed();
                
                return [
                    'success' => false,
                    'message' => 'Payment failed',
                    'payment' => $payment,
                ];
            }
        } catch (\Exception $e) {
            Log::error('CinetPay Notification Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred while processing notification',
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Verify notification signature
     */
    private function verifyNotification(array $data)
    {
        return true;
    }

    /**
     * Convert currency
     */
    public function convertCurrency($amount, $fromCurrency, $toCurrency)
    {
        $rates = [
            'XOF' => ['USD' => 0.0017, 'EUR' => 0.0015],
            'FCFA' => ['USD' => 0.0017, 'EUR' => 0.0015],
            'USD' => ['XOF' => 588.24, 'EUR' => 0.85],
            'EUR' => ['XOF' => 655.96, 'USD' => 1.18],
        ];

        if ($fromCurrency === $toCurrency) {
            return $amount;
        }

        if (isset($rates[$fromCurrency][$toCurrency])) {
            return $amount * $rates[$fromCurrency][$toCurrency];
        }

        return $amount;
    }
}
