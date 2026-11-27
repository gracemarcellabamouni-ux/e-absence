<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Refus d'une demande par le DSI : le motif de refus est obligatoire
 * (cf. cahier des charges, § 2 et § 3).
 */
class RefusDemandeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->estDsi() ?? false;
    }

    public function rules(): array
    {
        return [
            'motif_refus' => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'motif_refus.required' => 'Le motif du refus est obligatoire.',
            'motif_refus.min' => 'Merci de détailler le motif du refus (10 caractères minimum).',
        ];
    }

    public function attributes(): array
    {
        return ['motif_refus' => 'motif de refus'];
    }
}
