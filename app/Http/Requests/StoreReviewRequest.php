<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->hasRole('reviewer');
    }

    public function rules(): array
    {
        return [
            'proposition' => 'required|in:acceptation,acceptation_sous_reserve_correction,rejet',
            'observation' => 'required|string|min:10',
        ];
    }

    public function messages(): array
    {
        return [
            'proposition.required' => 'La proposition est obligatoire.',
            'proposition.in'       => 'La proposition doit être : acceptation, correction ou rejet.',
            'observation.required' => 'L\'observation est obligatoire.',
            'observation.min'      => 'L\'observation doit contenir au moins 10 caractères.',
        ];
    }
}
