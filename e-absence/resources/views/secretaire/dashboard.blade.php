@extends('layouts.app')

@section('title', 'Statistiques')

@section('breadcrumb')
    <x-breadcrumb :items="[
        ['label' => 'Accueil', 'url' => route('tableau-de-bord')],
        ['label' => 'Statistiques']
    ]" />
@endsection

@section('page-title', 'Tableau de bord — Secrétariat')
@section('page-subtitle', 'Suivi des autorisations d\'absence · consultation uniquement')

@section('page-actions')
    <a href="{{ route('secretaire.demandes.index') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-list-check me-1"></i>Liste des demandes
    </a>
@endsection

@section('content')
    <div class="ea-inline-alert ea-inline-alert--info mb-4">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-info-circle"></i>
            <span>Rôle de suivi : la décision d'acceptation ou de refus appartient au DSI.</span>
        </div>
    </div>

    <!-- KPI (cliquables : ouvrent la liste filtrée) -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-md-6 col-xl-3">
            <a href="{{ route('secretaire.demandes.index') }}" class="ea-kpi-lien">
                <x-stat-card :value="$total" label="Total des demandes" sub="Tous statuts confondus" />
            </a>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <a href="{{ route('secretaire.demandes.index', ['statut' => 'en_attente']) }}" class="ea-kpi-lien">
                <x-stat-card :value="$enAttente" label="En attente" sub="Décision du DSI attendue" variant="warning" />
            </a>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <a href="{{ route('secretaire.demandes.index', ['statut' => 'acceptee']) }}" class="ea-kpi-lien">
                <x-stat-card :value="$acceptees" label="Acceptées" sub="Absences autorisées" variant="success" />
            </a>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <a href="{{ route('secretaire.demandes.index', ['statut' => 'refusee']) }}" class="ea-kpi-lien">
                <x-stat-card :value="$refusees" label="Refusées" sub="Avec motif communiqué" variant="danger" />
            </a>
        </div>
    </div>

    <!-- Graphiques -->
    <div class="row g-4 mb-4">
        <div class="col-lg-5">
            <x-card title="Répartition par statut">
                @if ($total > 0)
                    <div id="graphique-statuts"></div>
                @else
                    <div class="ea-vide"><i class="bi bi-pie-chart"></i>Aucune donnée pour le moment.</div>
                @endif
            </x-card>
        </div>
        <div class="col-lg-7">
            <x-card title="Répartition par motif">
                @if ($total > 0)
                    <div id="graphique-motifs"></div>
                @else
                    <div class="ea-vide"><i class="bi bi-bar-chart"></i>Aucune donnée pour le moment.</div>
                @endif
            </x-card>
        </div>
    </div>

    <!-- Demandes récentes -->
    <x-card title="Demandes récentes" :padding="false">
        <x-slot name="headerActions">
            <a href="{{ route('secretaire.demandes.index') }}" class="btn btn-sm btn-link ea-link-muted text-decoration-none">
                Tout voir <i class="bi bi-chevron-right"></i>
            </a>
        </x-slot>
        <x-data-table :headers="['Agent', 'Service', 'Période', 'Motif', 'Statut', '']">
            @forelse ($recentes as $demande)
                <tr>
                    <td class="fw-medium">{{ $demande->agent->nom_complet }}</td>
                    <td><span class="ea-chip">{{ $demande->agent->service }}</span></td>
                    <td><span class="small font-monospace text-nowrap">{{ $demande->date_debut->format('d/m/Y') }} → {{ $demande->date_fin->format('d/m/Y') }}</span></td>
                    <td>{{ $demande->motif->libelle() }}</td>
                    <td><x-statut-demande :statut="$demande->statut" /></td>
                    <td class="text-end">
                        <a href="{{ route('secretaire.demandes.show', $demande) }}" class="btn btn-sm btn-link ea-link-muted text-decoration-none">
                            <i class="bi bi-eye me-1"></i>Voir
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Aucune demande enregistrée.</td></tr>
            @endforelse
        </x-data-table>
    </x-card>
@endsection

@push('scripts')
    @if ($total > 0)
        <script src="{{ asset('vendor/apexcharts/apexcharts.min.js') }}"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var police = "'Inter', sans-serif";

                new ApexCharts(document.querySelector('#graphique-statuts'), {
                    series: [{{ $enAttente }}, {{ $acceptees }}, {{ $refusees }}],
                    labels: ['En attente', 'Acceptées', 'Refusées'],
                    chart: { type: 'donut', height: 260, fontFamily: police },
                    colors: ['#b45309', '#047857', '#dc2626'],
                    plotOptions: { pie: { donut: { size: '65%' } } },
                    dataLabels: { enabled: false },
                    legend: { position: 'right', fontSize: '12px', markers: { size: 5 } },
                    stroke: { width: 0 }
                }).render();

                new ApexCharts(document.querySelector('#graphique-motifs'), {
                    series: [{ name: 'Demandes', data: {!! json_encode(array_values($parMotif)) !!} }],
                    chart: { type: 'bar', height: 260, fontFamily: police, toolbar: { show: false } },
                    plotOptions: { bar: { horizontal: true, borderRadius: 4, barHeight: '55%' } },
                    dataLabels: { enabled: true, style: { fontSize: '12px', fontWeight: 600 } },
                    xaxis: {
                        categories: {!! json_encode(array_keys($parMotif)) !!},
                        labels: {
                            formatter: function (v) { return Math.round(v); },
                            style: { fontSize: '11px', colors: '#5d7168' }
                        }
                    },
                    yaxis: { labels: { style: { fontSize: '12px', fontWeight: 600, colors: '#0b3d2e' } } },
                    grid: { borderColor: '#e7efea', xaxis: { lines: { show: true } }, yaxis: { lines: { show: false } } },
                    colors: ['#0b3d2e']
                }).render();
            });
        </script>
    @endif
@endpush
