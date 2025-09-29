<?php

namespace App\Http\Controllers;

use Midtrans\Config;
use GuzzleHttp\Client;
use App\Models\Payments;
use App\Models\Donations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\DonationRequest;
use App\Http\Resources\DonationResource;
use App\Http\Resources\DonaitionResource;

class DonationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $donations = Donations::all();

        return response()->json([
            'message' => 'Donations retrieved successfully',
            'data' => DonationResource::collection($donations),
            'error' => null
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DonationRequest $request)
    {
        $validated = $request->validated();
        DB::beginTransaction();
        try {
            $donation = Donations::create($validated);

            $payments = Payments::create([
                'donation_id'      => $donation->id,
                'payment_method'   => 'manual',
                'transaction_code' => uniqid(),
                'status'           => 'pending',
                'paid_at'         => now()->format('Y-m-d H:i:s'),
            ]);

            Config::$serverKey = config('app.midtrans.server_key');
            Config::$isProduction = config('app.midtrans.is_production');
            Config::$isSanitized = true;
            Config::$is3ds = true;


            $params = array(
                'transaction_details' => array(
                    'order_id' => $payments->transaction_code,
                    'gross_amount' => $donation->amount,
                ),
                'customer_details' => array(
                    'first_name' => 'budi',
                    'last_name' => 'pratama',
                    'email' => 'budi.pra@example.com',
                    'phone' => '08111222333',
                ),
            );

            $snapToken = \Midtrans\Snap::createTransaction($params);

            DB::commit();
            return response()->json([
                'message' => 'Donation created successfully',
                'data' => [
                    'donation' => new DonationResource($donation),
                    'payment' => $payments,
                    'snap_token' => $snapToken->token,
                    'redirect_url' => $snapToken->redirect_url
                ],
                'error' => null
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to create donation',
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
        try {
            $donation = Donations::findOrFail($id);

            return response()->json([
                'message' => 'Donation retrieved successfully',
                'data' => new DonationResource($donation),
                'error' => null
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Donation not found',
                'data' => null,
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DonationRequest $request, string $id)
    {
        $validated = $request->validated();

        try {
            $donation = Donations::findOrFail($id);
            $donation->update($validated);

            return response()->json([
                'message' => 'Donation updated successfully',
                'data' => new DonationResource($donation),
                'error' => null
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update donation',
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
        try {
            $donation = Donations::findOrFail($id);
            $donation->delete();

            return response()->json([
                'message' => 'Donation deleted successfully',
                'data' => null,
                'error' => null
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete donation',
                'data' => null,
                'error' => $e->getMessage()
            ], 500);
        }
    }


    // Notify from midtrans
    public function notify(Request $request)
    {
        $payload = $request->all();

        // Process the payload as needed
        // For example, update payment status based on the notification

        switch($payload['transaction_status']) {
            case 'capture':
            case 'settlement':
                $status = 'completed';
                break;
            case 'pending':
                $status = 'pending';
                break;
            case 'deny':
            case 'expire':
            case 'cancel':
                $status = 'failed';
                break;
            default:
                $status = 'pending';
                break;
        }

        try {
            DB::beginTransaction();

            Payments::where('transaction_code', $payload['order_id'])->update([
                'status' => $status,
                'paid_at' => now()->format('Y-m-d H:i:s'),
                'payment_method' => $payload['payment_type']
            ]);

            DB::commit();

            \Log::info('Payment status updated successfully for order_id: ' . $payload['order_id']);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Failed to update payment status for order_id: ' . $payload['order_id']);
        }
    }
}
