<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PromoCode;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class PromoCodeController extends Controller
{
    // Admin: List all promo codes
    public function index()
    {
        $promoCodes = PromoCode::orderBy('created_at', 'desc')->get();
        return response()->json([
            'status' => 'success',
            'data' => $promoCodes,
        ]);
    }

    // Admin: Create a new promo code
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|unique:promo_codes',
            'type' => 'required|in:fixed,percent',
            'amount' => 'required|numeric|min:0',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after_or_equal:valid_from',
            'max_usage' => 'nullable|integer|min:1',
            'max_usage_per_user' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $promoCode = PromoCode::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Promo code created successfully',
            'data' => $promoCode,
        ], 201);
    }

    // Admin: Update a promo code
    public function update(Request $request, $id)
    {
        $promoCode = PromoCode::find($id);

        if (!$promoCode) {
            return response()->json([
                'status' => 'error',
                'message' => 'Promo code not found',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'code' => 'sometimes|string|unique:promo_codes,code,' . $id,
            'type' => 'sometimes|in:fixed,percent',
            'amount' => 'sometimes|numeric|min:0',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after_or_equal:valid_from',
            'max_usage' => 'nullable|integer|min:1',
            'max_usage_per_user' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $promoCode->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Promo code updated successfully',
            'data' => $promoCode,
        ]);
    }

    // Admin: Delete a promo code
    public function destroy($id)
    {
        $promoCode = PromoCode::find($id);

        if (!$promoCode) {
            return response()->json([
                'status' => 'error',
                'message' => 'Promo code not found',
            ], 404);
        }

        $promoCode->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Promo code deleted successfully',
        ]);
    }

    // User: Validate promo code
    public function validateCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string',
            'amount' => 'required|numeric|min:0', // Current transaction amount to calculate discount
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $code = $request->code;
        $transactionAmount = $request->amount;
        $promoCode = PromoCode::where('code', $code)->first();

        if (!$promoCode) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kode promo tidak ditemukan',
            ], 404);
        }

        if (!$promoCode->isValidForUser($request->user()->id)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kode promo tidak valid atau sudah kadaluarsa',
            ], 400);
        }

        // Calculate discount
        $discountAmount = 0;
        if ($promoCode->type === 'fixed') {
            $discountAmount = $promoCode->amount;
        } else {
            $discountAmount = ($transactionAmount * $promoCode->amount) / 100;
        }

        // Ensure discount doesn't exceed transaction amount
        if ($discountAmount > $transactionAmount) {
            $discountAmount = $transactionAmount;
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Kode promo valid',
            'data' => [
                'promo_code_id' => $promoCode->id,
                'code' => $promoCode->code,
                'type' => $promoCode->type,
                'amount' => $promoCode->amount,
                'discount_amount' => $discountAmount,
                'final_price' => $transactionAmount - $discountAmount,
            ],
        ]);
    }
}
