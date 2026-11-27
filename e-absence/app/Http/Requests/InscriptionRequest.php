<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

/**
 * Création de compte agent (cf. cahier des charges, § 5).
 */
class InscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'matricule' => ['required', 'string', 'max:50', 'unique:agents,matricule'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:agents,email'],
            'service' => ['required', 'string', 'max:100'],
            'fonction' => ['nullable', 'string', 'max:100'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ];
    }

    public function attributes(): array
    {
        return [
            'nom' => 'nom',
            'prenom' => 'prénom',
            'matricule' => 'matricule',
            'email' => 'email professionnel',
            'service' => 'service / direction',
            'fonction' => 'fonction',
            'password' => 'mot de passe',
        ];
    }
}
