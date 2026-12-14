<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactRequest extends FormRequest
{
    /**
     * Autorise tout visiteur à soumettre le formulaire de contact.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prépare et assainit les entrées avant validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => $this->sanitizeSingleLine($this->input('name')),
            'email' => $this->sanitizeSingleLine($this->input('email')),
            'subject' => $this->sanitizeSingleLine($this->input('subject')),
            'message' => is_string($this->input('message')) ? trim($this->input('message')) : $this->input('message'),
        ]);
    }

    /**
     * Règles de validation strictes des données entrantes.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email:rfc', 'max:180'],
            'subject' => [
                'required',
                'string',
                Rule::in([
                    'Proposition de projet',
                    "Opportunité d'emploi",
                    'Partenariat',
                    'Autre',
                    'Project Proposal',
                    'Job Opportunity',
                    'Partnership',
                    'Other',
                ]),
            ],
            'message' => ['required', 'string', 'min:10', 'max:4000'],
            'website' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Supprime les retours à la ligne pour prévenir l'injection d'en-têtes SMTP.
     */
    private function sanitizeSingleLine(mixed $value): mixed
    {
        if (! is_string($value)) {
            return $value;
        }

        return trim(str_replace(["\r", "\n"], ' ', $value));
    }
}
