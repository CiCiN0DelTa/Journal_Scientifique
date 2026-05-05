<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class AssignReviewersRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->hasRole('editeur', 'editeur_chef');
    }

    public function rules(): array
    {
        return [
            'reviewers'   => 'required|array|min:3',
            'reviewers.*' => 'required|integer|exists:users,id',
        ];
    }

    public function messages(): array
    {
        return [
            'reviewers.required' => 'Vous devez sélectionner des reviewers.',
            'reviewers.min'      => 'Vous devez affecter au minimum 3 reviewers.',
            'reviewers.*.exists' => 'Un des reviewers sélectionnés n\'existe pas.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->has('reviewers')) {
                foreach ($this->reviewers as $reviewerId) {
                    $user = User::find($reviewerId);
                    if ($user && $user->role !== 'reviewer') {
                        $validator->errors()->add('reviewers', "L'utilisateur {$user->name} n'est pas un reviewer.");
                    }
                }
            }
        });
    }
}
