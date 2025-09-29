<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'donation' => [
                'id' => $this->donation->id,
                'user' => $this->donation->user ? [
                    'id' => $this->donation->user->id,
                    'name' => $this->donation->user->name,
                    'email' => $this->donation->user->email,
                ] : 'Anonim',
                'campaign' => $this->donation->campaign ? [
                    'id' => $this->donation->campaign->id,
                    'title' => $this->donation->campaign->title,
                    'description' => $this->donation->campaign->description,
                    'goal_amount' => $this->donation->campaign->goal_amount,
                    'current_amount' => $this->donation->campaign->current_amount,
                    'start_date' => $this->donation->campaign->start_date,
                    'end_date' => $this->donation->campaign->end_date,
                    'created_at' => $this->donation->campaign->created_at,
                    'updated_at' => $this->donation->campaign->updated_at,
                ] : null,
                'amount' => $this->donation->amount,
                'created_at' => $this->donation->created_at,
                'updated_at' => $this->donation->updated_at,
            ],
            'payment_method' => $this->payment_method,
            'transaction_code' => $this->transaction_code,
            'status' => $this->status,
            'paid_at' => $this->paid_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
