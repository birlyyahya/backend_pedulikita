<?php

namespace App\Http\Controllers;

use App\Models\Payments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\PaymentRequest;
use App\Http\Resources\PaymentResource;
use Faker\Provider\ar_EG\Payment;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $payment = Payments::all();

        return response()->json([
            'message' => 'Payments retrieved successfully',
            'data' => PaymentResource::collection($payment),
            'error' => null
        ], 200);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(PaymentRequest $request)
    {
        $validated = $request->validated();

        DB::beginTransaction();
        try {
            $payment = Payments::create($validated);
            $payment->load(['donation.user', 'donation.campaign']);

            DB::commit();
            return response()->json([
                'message' => 'Payment created successfully',
                'data' => new PaymentResource($payment),
                'error' => null
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Payment creation failed',
                'data' => null,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $payment = Payments::findOrFail($id);

        return response()->json([
            'message' => 'Payment retrieved successfully',
            'data' => new PaymentResource($payment),
            'error' => null
        ], 200);
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(PaymentRequest $request, string $id)
    {
        $validated = $request->validated();

        DB::beginTransaction();
        try {
            $payment = Payments::findOrFail($id);
            $payment->update($validated);
            $payment->load(['donation.user', 'donation.campaign']);

            DB::commit();
            return response()->json([
                'message' => 'Payment updated successfully',
                'data' => new PaymentResource($payment),
                'error' => null
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Payment update failed',
                'data' => null,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
