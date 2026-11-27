<?php

namespace App\Http\Requests;

use App\Enums\MotifAbsence;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Validation\Validator;

/**
 * Formulaire de demande d'absence (cf. cahier des charges, § 4).
 * Sert à la fois à la création et à la modification.
 */
class DemandeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'date_debut' => ['required', 'date'],
            'date_fin' => ['required', 'date', 'after_or_equal:date_debut'],
            'motif' => ['required', new Enum(MotifAbsence::class)],
            'justificatif' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:4096'],
        ];
    }

    /**
     * Le justificatif est obligatoire pour certains motifs (maladie, formation).
     * En modification, un justificatif déjà envoyé reste valable.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $motif = MotifAbsence::tryFrom((string) $this->input('motif'));

            if (! $motif || ! $motif->justificatifObligatoire()) {
                return;
            }

            $dejaFourni = $this->route('demande')?->justificatif;

            if (! $this->hasFile('justificatif') && ! $dejaFourni) {
                $validator->errors()->add(
                    'justificatif',
                    "Un justificatif est obligatoire pour le motif « {$motif->libelle()} »."
                );
            }
        });
    }

    public function attributes(): array
    {
        return [
            'date_debut' => 'date de début',
            'date_fin' => 'date de fin',
            'motif' => 'motif',
            'justificatif' => 'justificatif',
        ];
    }
}
