<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'donation_id' => 'required|exists:donations,id',
            'payment_method' => 'string|max:255',
            'transaction_code' => 'unique:payments,transaction_code',
            'status' => 'required|in:pending,completed,failed',
            'paid_at' => 'nullable|datetime',
        ];
    }
}
