{{-- Formulaire de demande d'absence (cahier des charges, § 4) --}}
@php($demandeExistante = $demande ?? null)

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="date_debut" class="form-label fw-semibold">Date de début <span class="text-danger">*</span></label>
        <input type="date" id="date_debut" name="date_debut"
               class="form-control @error('date_debut') is-invalid @enderror"
               value="{{ old('date_debut', $demandeExistante?->date_debut?->format('Y-m-d')) }}" required>
        @error('date_debut')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="date_fin" class="form-label fw-semibold">Date de fin <span class="text-danger">*</span></label>
        <input type="date" id="date_fin" name="date_fin"
               class="form-control @error('date_fin') is-invalid @enderror"
               value="{{ old('date_fin', $demandeExistante?->date_fin?->format('Y-m-d')) }}" required>
        @error('date_fin')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-3">
    <label for="motif" class="form-label fw-semibold">Motif <span class="text-danger">*</span></label>
    <select id="motif" name="motif" class="form-select @error('motif') is-invalid @enderror" required>
        <option value="">Choisir un motif…</option>
        @foreach ($motifs as $motifOption)
            <option value="{{ $motifOption->value }}"
                    data-justificatif="{{ $motifOption->justificatifObligatoire() ? '1' : '0' }}"
                    @selected(old('motif', $demandeExistante?->motif?->value) === $motifOption->value)>
                {{ $motifOption->libelle() }}{{ $motifOption->justificatifObligatoire() ? ' — justificatif obligatoire' : '' }}
            </option>
        @endforeach
    </select>
    @error('motif')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-1">
    <label for="justificatif" class="form-label fw-semibold">
        Justificatif <span id="marqueur-obligatoire" class="text-danger d-none">*</span>
    </label>

    @if ($demandeExistante?->justificatif)
        <div class="ea-inline-alert ea-inline-alert--info mb-2">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-paperclip"></i>
                <span>Justificatif déjà transmis. Déposez un nouveau fichier pour le remplacer.</span>
            </div>
            <a href="{{ asset('storage/' . $demandeExistante->justificatif) }}" target="_blank" class="ea-inline-alert__action">
                Ouvrir <i class="bi bi-box-arrow-up-right"></i>
            </a>
        </div>
    @endif

    <input type="file" id="justificatif" name="justificatif"
           class="form-control @error('justificatif') is-invalid @enderror"
           accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
    @error('justificatif')<div class="invalid-feedback">{{ $message }}</div>@enderror
    <div class="form-text">
        PDF, JPG, PNG, DOC ou DOCX — 4 Mo maximum. Obligatoire pour les motifs « Maladie » et « Formation ».
    </div>
</div>

@push('scripts')
<script>
    // Signale visuellement le justificatif obligatoire selon le motif choisi
    (function () {
        var motif = document.getElementById('motif');
        var marqueur = document.getElementById('marqueur-obligatoire');
        function majObligatoire() {
            var option = motif.options[motif.selectedIndex];
            marqueur.classList.toggle('d-none', !option || option.dataset.justificatif !== '1');
        }
        motif.addEventListener('change', majObligatoire);
        majObligatoire();
    })();
</script>
@endpush
