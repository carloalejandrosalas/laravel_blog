<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSubscriberRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $subscriberId = $this->route('subscriber')->id ?? null;

        return [
            'subscription_id' => ['required', 'string', 'unique:subscribers,subscription_id,'.$subscriberId],
            'email' => ['required', 'email', 'unique:subscribers,email,'.$subscriberId],
            'is_active' => ['sometimes', 'required', 'in:true'],
        ];
    }
}
