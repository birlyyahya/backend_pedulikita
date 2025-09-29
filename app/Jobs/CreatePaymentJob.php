<?php

namespace App\Jobs;

use App\Models\Payments;
use App\Models\Donations;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class CreatePaymentJob implements ShouldQueue
{
    use Queueable;

    public $donation;
    /**
     * Create a new job instance.
     */
    public function __construct(Donations $donation)
    {
        $this->donation = $donation;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
         Payments::create([
            'donation_id'      => $this->donation->id,
            'payment_method'   => 'manual',
            'transaction_code' => 'TRX-' . uniqid(),
            'status'           => 'pending',
            'paid_at'         => now()->format('Y-m-d H:i:s'),
        ]);
    }
}
