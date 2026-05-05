<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResubmitArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->hasRole('auteur');
    }

    public function rules(): array
    {
        return [
            'titre'       => 'required|string|max:255',
            'description' => 'required|string',
            'fichier_pdf' => 'required|file|mimes:pdf|max:10240',
        ];
    }

    public function messages(): array
    {
        return [
            'titre.required'       => 'Le titre est obligatoire.',
            'titre.max'            => 'Le titre ne doit pas dépasser 255 caractères.',
            'description.required' => 'La description est obligatoire.',
            'fichier_pdf.required' => 'Le fichier PDF de la version corrigée est obligatoire.',
            'fichier_pdf.mimes'    => 'Le fichier doit être au format PDF.',
            'fichier_pdf.max'      => 'Le fichier ne doit pas dépasser 10 Mo.',
        ];
    }
}
