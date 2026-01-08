<?php

namespace App\Http\Requests\Payment;

use Illuminate\Foundation\Http\FormRequest;

class ProcessPaymentRequest extends FormRequest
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
        $gateway = $this->input('gateway', config('payment.default_gateway'));

        $rules = [
            'order_id' => 'required|exists:orders,id',
            'payment_method' => 'required|string|max:255',
            'gateway' => 'sometimes|string|in:credit_card,paypal',
        ];

        // Gateway-specific validation
        if ($gateway === 'credit_card') {
            $rules['card_number'] = 'required|string';
            $rules['cvv'] = 'required|string|min:3|max:4';
        } elseif ($gateway === 'paypal') {
            $rules['email'] = 'required|email';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'order_id.required' => 'The order ID field is required.',
            'order_id.exists' => 'The selected order does not exist.',
            'payment_method.required' => 'The payment method field is required.',
            'gateway.in' => 'The gateway must be one of: credit_card, paypal.',
            'card_number.required' => 'Card number is required for credit card payments.',
            'cvv.required' => 'CVV is required for credit card payments.',
            'cvv.min' => 'CVV must be at least 3 characters.',
            'cvv.max' => 'CVV must not exceed 4 characters.',
            'email.required' => 'Email is required for PayPal payments.',
            'email.email' => 'Email must be a valid email address.',
        ];
    }
}
