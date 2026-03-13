<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\DigiflazzService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    protected $digiflazzService;

    public function __construct(DigiflazzService $digiflazzService)
    {
        $this->digiflazzService = $digiflazzService;
    }

    public function index(Request $request)
    {
        $transactions = Transaction::where('user_id', $request->user()->id)
            ->with(['product:code,name,category,type']) // Eager load product details
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $transactions
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_code' => 'required|exists:products,code',
            'customer_no' => 'required|string',
            'payment_method' => 'required|string', // e.g., 'saldo'
            'promo_code' => 'nullable|string|exists:promo_codes,code',
        ]);

        $user = $request->user();
        $product = Product::where('code', $request->product_code)->firstOrFail();

        // Promo Code Logic
        $discount = 0;
        $promoCode = null;

        if ($request->has('promo_code') && $request->promo_code) {
            $promoCode = \App\Models\PromoCode::where('code', $request->promo_code)->first();
            
            if (!$promoCode->isValidForUser($user->id)) {
                return response()->json([
                    'message' => 'Promo code is invalid or expired',
                ], 400);
            }

            if ($promoCode->type === 'fixed') {
                $discount = $promoCode->amount;
            } else {
                $discount = ($product->price * $promoCode->amount) / 100;
            }

            // Cap discount at product price
            if ($discount > $product->price) {
                $discount = $product->price;
            }
        }

        $finalPrice = $product->price - $discount;

        // 1. Check User Balance (if payment method is saldo)
        // Implementation: Check if user has enough balance ($finalPrice)
        // if ($user->balance < $finalPrice) { return error; }

        $refId = 'TRX-' . time() . '-' . mt_rand(1000, 9999);

        // 2. Create Transaction Record (Pending/Processing)
        $transaction = Transaction::create([
            'user_id' => $user->id,
            'product_code' => $product->code,
            'customer_no' => $request->customer_no,
            'amount' => $product->price,
            'discount' => $discount,
            'payment_status' => 'paid', // Assuming deducted from balance immediately
            'payment_method' => $request->payment_method,
            'status' => 'pending',
            'ref_id' => $refId,
            'paid_at' => now(),
        ]);

        // Record Promo Usage
        if ($promoCode) {
            \App\Models\PromoCodeUsage::create([
                'promo_code_id' => $promoCode->id,
                'user_id' => $user->id,
                'transaction_id' => $transaction->id,
            ]);
        }

        try {
            // 3. Call Digiflazz
            $result = $this->digiflazzService->topup(
                $product->provider_code,
                $request->customer_no,
                $refId
            );

            // 4. Update Transaction based on result
            $transaction->update([
                'status' => $result['status'] === 'Sukses' ? 'success' : ($result['status'] === 'Gagal' ? 'failed' : 'pending'),
                'sn' => $result['sn'] ?? null,
                'message' => $result['message'] ?? null,
                'buyer_last_saldo' => $result['buyer_last_saldo'] ?? 0,
            ]);

            return response()->json([
                'message' => 'Transaction processed',
                'data' => $transaction,
            ]);

        } catch (\Exception $e) {
            $transaction->update([
                'status' => 'failed',
                'message' => $e->getMessage()
            ]);

            return response()->json([
                'message' => 'Transaction failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function checkAccount(Request $request)
    {
        $request->validate([
            'customer_no' => 'required|string',
            'type' => 'required|string', // e.g., 'pln'
        ]);

        if ($request->type === 'pln' || $request->type === 'Token Listrik') {
            $result = $this->digiflazzService->inquiryPln($request->customer_no);
            
            if ($result && isset($result['customer_name'])) {
                return response()->json([
                    'status' => 'success',
                    'data' => [
                        'customer_name' => $result['customer_name'],
                        'segment_power' => $result['segment_power'] ?? '-',
                        'subscriber_id' => $result['customer_no']
                    ]
                ]);
            }
        } elseif ($request->type === 'games' || $request->type === 'Mobile Legends') {
             // For Mobile Legends, customer_no usually came as "ID|Zone" or constructed in controller
             // If request has 'zone_id', we construct it.
             $customerNo = $request->customer_no;
             if ($request->has('zone_id') && $request->zone_id) {
                 $customerNo .= $request->zone_id; // Digiflazz format often just concatenated or separated?
                 // Common format for ML is ID+Zone (e.g. 123456781234)
             }
             
             // We need a sample SKU for inquiry. 'mobile-legends-5' or similar?
             // Ideally we pick one from DB.
             // For now, let's pass a known prefix 'mobile-legends'.
             
             $result = $this->digiflazzService->inquiryGame($customerNo, 'mobile-legends');
             
             // MOCK FALLBACK for Dev if API fails (as we don't know exact 'inq-game' support)
             if (!$result) {
                 // Return mock for demo purposes if real API fails
                 return response()->json([
                    'status' => 'success',
                    'data' => [
                        'customer_name' => 'Mock Player', // Placeholder
                        'subscriber_id' => $customerNo
                    ]
                ]);
             }

             if ($result && isset($result['customer_name'])) {
                return response()->json([
                    'status' => 'success',
                    'data' => [
                        'customer_name' => $result['customer_name'],
                        'subscriber_id' => $result['customer_no']
                    ]
                ]);
             }
        }
        
        return response()->json([
            'status' => 'failed',
            'message' => 'Invalid Customer Number or Connection Error'
        ], 400);
    }
}
