<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DonationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        if($this->is_anonymous){
            $anonim = 'Anonim';
        }

        return [
            'id' => $this->id,
            'user' => $this->user_id ? [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'email' => $this->user->email,
            ] : null,
            'campaign' => [
                'id' => $this->campaign->id,
                'title' => $this->campaign->title,
                'description' => $this->campaign->description,
                'goal_amount' => $this->campaign->goal_amount,
                'current_amount' => $this->campaign->current_amount,
                'start_date' => $this->campaign->start_date,
                'end_date' => $this->campaign->end_date,
                'status' => $this->campaign->status,
                'image' => $this->campaign->image,
            ],
            'is_anonymous' => $anonim ?? 0,
            'amount' => $this->amount,
            'payment_id' => $this->payment_id,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
