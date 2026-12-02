@extends('layouts.app')

@section('title', 'Administration & Suivi des Diagnostics • SPESORA GROUP')
@section('meta_robots', 'noindex, nofollow')
@section('navbar_class', 'navbar-transparent')

@section('content')
<!-- Titan Page Header avec bkgrnd.png -->
<section class="module bg-dark-60 about-page-header bg-spesora-plum-bkgrnd" data-background="{{ asset('assets/img/bkgrnd.png') }}" style="padding: 90px 0 50px;">
    <div class="container">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="module-title font-alt align-left" style="margin-bottom: 10px;">Tableau de Bord Consultant SPESORA</h1>
                <div class="module-subtitle font-serif align-left" style="margin-bottom: 0;">Module 10 : Suivi statistique des diagnostics Flash, pipeline de leads et livrables</div>
            </div>
            <div class="col-sm-4 text-right" style="padding-top: 15px;">
                <div class="btn-group" style="margin-right: 6px;">
                    <button type="button" class="btn btn-border-w btn-round btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-eye"></i> Templates Emails <span class="caret"></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-right">
                        <li><a href="{{ localized_route('admin.mail-preview', ['type' => 'client']) }}" target="_blank"><i class="fa fa-user text-primary"></i> Email Rapport Client</a></li>
                        <li><a href="{{ localized_route('admin.mail-preview', ['type' => 'admin']) }}" target="_blank"><i class="fa fa-bell text-danger"></i> Email Alerte Consultant SPESORA</a></li>
                        <li><a href="{{ localized_route('admin.mail-preview', ['type' => 'consulting']) }}" target="_blank"><i class="fa fa-headphones text-success"></i> Email Demande d'Accompagnement</a></li>
                    </ul>
                </div>
                <a href="{{ localized_route('diagnostic.create') }}" class="btn btn-spesora-green btn-round btn-sm">
                    <i class="fa fa-plus-circle"></i> Nouveau diagnostic
                </a>
            </div>
        </div>
    </div>
</section>

<div class="main">
    <section class="module-small">
        <div class="container">
            <!-- KPIs Row -->
            <div class="row mb-30">
                <div class="col-md-3 col-sm-6">
                    <div class="spesora-card" style="border-left: 4px solid var(--spesora-plum);">
                        <div class="font-alt text-muted" style="font-size: 11px;">TOTAL DIAGNOSTICS</div>
                        <div style="font-size: 32px; font-weight: 700; margin-top: 5px;">{{ $totalDiagnostics }}</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="spesora-card" style="border-left: 4px solid #0284c7;">
                        <div class="font-alt text-muted" style="font-size: 11px;">ORGANISATIONS AUDITÉES</div>
                        <div style="font-size: 32px; font-weight: 700; margin-top: 5px;">{{ $totalOrganizations }}</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="spesora-card" style="border-left: 4px solid var(--spesora-green);">
                        <div class="font-alt text-muted" style="font-size: 11px;">MATURITÉ MOYENNE</div>
                        <div style="font-size: 32px; font-weight: 700; color: var(--spesora-green); margin-top: 5px;">{{ $averageMaturity }}<small class="text-muted" style="font-size: 14px;">/100</small></div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="spesora-card" style="border-left: 4px solid #f59e0b;">
                        <div class="font-alt text-muted" style="font-size: 11px;">ADÉQUATION CIBLE MOYENNE</div>
                        <div style="font-size: 32px; font-weight: 700; color: #d97706; margin-top: 5px;">{{ $averageReadiness }}<small class="text-muted" style="font-size: 14px;">/100</small></div>
                    </div>
                </div>
            </div>

            <!-- Filtres & Recherche -->
            <div class="spesora-card">
                <form method="GET" action="{{ localized_route('admin.dashboard') }}" class="row">
                    <div class="col-md-6" style="margin-bottom: 10px;">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-search"></i></span>
                            <input type="text" name="search" class="form-control" placeholder="Rechercher par organisation, email ou secteur..." value="{{ $search ?? '' }}">
                        </div>
                    </div>
                    <div class="col-md-3" style="margin-bottom: 10px;">
                        <select name="status" class="form-control">
                            <option value="">Tous les statuts</option>
                            <option value="completed" @if(($status ?? '') === 'completed') selected @endif>Complété</option>
                            <option value="reviewed" @if(($status ?? '') === 'reviewed') selected @endif>Revu par consultant</option>
                            <option value="archived" @if(($status ?? '') === 'archived') selected @endif>Archivé</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-d btn-round" style="width: 75%;">Filtrer</button>
                        @if(!empty($search) || !empty($status))
                        <a href="{{ localized_route('admin.dashboard') }}" class="btn btn-default btn-round" title="Réinitialiser"><i class="fa fa-times"></i></a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Diagnostics List Table -->
            <div class="spesora-card">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px;">
                    <h4 class="font-alt" style="margin: 0;">Historique des Diagnostics Réalisés</h4>
                    <span class="text-muted small">{{ $recentDiagnostics->total() }} résultat(s)</span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Organisation</th>
                                <th>Secteur / Taille</th>
                                <th>Maturité SI</th>
                                <th>Adéquation Cible</th>
                                <th>Statut</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentDiagnostics as $diag)
                            <tr>
                                <td>
                                    <div>{{ $diag->created_at->format('d/m/Y') }}</div>
                                    <small class="text-muted">{{ $diag->created_at->format('H:i') }}</small>
                                </td>
                                <td>
                                    <strong>{{ $diag->organization->name }}</strong>
                                    @if($diag->organization->contact_email)
                                    <div class="text-muted" style="font-size: 12px;">
                                        <i class="fa fa-envelope"></i> {{ $diag->organization->contact_email }}
                                    </div>
                                    @endif
                                    @if($diag->organization->contact_phone)
                                    <div class="text-muted" style="font-size: 12px;">
                                        <i class="fa fa-phone"></i> {{ $diag->organization->contact_phone }}
                                    </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="label label-default">{{ $diag->organization->sector }}</span>
                                    <span class="label label-info">{{ strtoupper($diag->organization->size) }}</span>
                                </td>
                                <td>
                                    <strong>{{ $diag->global_score }}</strong><small class="text-muted">/100</small>
                                </td>
                                <td>
                                    <span class="label @if($diag->target_readiness_score >= 80) label-success @elseif($diag->target_readiness_score >= 55) label-warning @else label-danger @endif">
                                        {{ $diag->target_readiness_score }}/100
                                    </span>
                                </td>
                                <td>
                                    <span class="label label-primary">{{ ucfirst($diag->status) }}</span>
                                </td>
                                <td class="text-right">
                                    <div class="btn-group btn-group-xs">
                                        <a href="{{ localized_route('diagnostic.report', ['diagnostic' => $diag->uuid]) }}" class="btn btn-default" title="Voir le rapport">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                        <a href="{{ localized_route('diagnostic.print', ['diagnostic' => $diag->uuid]) }}" class="btn btn-default" target="_blank" title="Format Impression / PDF">
                                            <i class="fa fa-print"></i>
                                        </a>
                                        <form action="{{ localized_route('admin.diagnostic.destroy', ['diagnostic' => $diag->uuid]) }}" method="POST" style="display: inline;" onsubmit="return confirm('Confirmer la suppression de ce diagnostic ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" title="Supprimer">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted" style="padding: 30px;">
                                    Aucun diagnostic enregistré correspondant aux critères.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($recentDiagnostics->hasPages())
                <div class="mt-20">
                    {{ $recentDiagnostics->links() }}
                </div>
                @endif
            </div>
        </div>
    </section>
</div>
@endsection
