@extends('layouts.app')

@section('title', 'Rapport de Diagnostic • ' . $organization->name)
@section('meta_robots', 'noindex, nofollow')
@section('navbar_class', 'navbar-transparent')

@section('content')
<!-- Titan Page Header avec bkgrnd.png -->
<section class="module bg-dark-60 about-page-header bg-spesora-plum-bkgrnd no-print" data-background="{{ asset('assets/img/bkgrnd.png') }}" style="padding: 90px 0 45px;">
    <div class="container">
        <div class="row">
            <div class="col-sm-7">
                <span class="label label-info font-alt">{{ strtoupper($organization->sector) }}</span>
                <span class="label label-default font-alt">{{ strtoupper($organization->size) }}</span>
                <h1 class="module-title font-alt align-left" style="margin-top: 12px; margin-bottom: 5px;">{{ $organization->name }}</h1>
                <div class="module-subtitle font-serif align-left" style="margin-bottom: 0;">
                    Réf. #{{ substr($diagnostic->uuid, 0, 8) }} &bull; {{ $diagnostic->created_at->format('d/m/Y H:i') }}
                </div>
            </div>
            <div class="col-sm-5 text-right" style="padding-top: 20px;">
                <a href="{{ localized_route('diagnostic.create') }}" class="btn btn-border-w btn-round btn-xs" style="margin: 3px;">
                    <i class="fa fa-arrow-left"></i> {{ app()->getLocale() === 'en' ? 'New Diagnostic' : 'Nouveau diagnostic' }}
                </a>
                <button type="button" class="btn btn-w btn-round btn-xs" data-toggle="modal" data-target="#emailModal" style="margin: 3px;">
                    <i class="fa fa-envelope"></i> {{ app()->getLocale() === 'en' ? 'Send by email' : 'Envoyer par email' }}
                </button>
                <a href="{{ localized_route('diagnostic.print', ['diagnostic' => $diagnostic->uuid]) }}" class="btn btn-w btn-round btn-xs" target="_blank" style="margin: 3px;">
                    <i class="fa fa-file-pdf-o"></i> {{ app()->getLocale() === 'en' ? 'A4 / PDF format' : 'Format A4 / PDF' }}
                </a>
                <button onclick="window.print()" class="btn btn-w btn-round btn-xs" style="margin: 3px;">
                    <i class="fa fa-print"></i> {{ app()->getLocale() === 'en' ? 'Print' : 'Imprimer' }}
                </button>
                <button type="button" class="btn btn-spesora-green btn-round btn-xs" data-toggle="modal" data-target="#consultingModal" style="margin: 3px;">
                    <i class="fa fa-headphones"></i> {{ app()->getLocale() === 'en' ? 'Request consultant call' : 'Être rappelé par un consultant' }}
                </button>
            </div>
        </div>
    </div>
</section>

<div class="main">
    <section class="module-small">
        <div class="container">
            <!-- Scores & Executive Summary -->
            <div class="spesora-card">
                <div class="row">
                    <div class="col-md-8">
                        <h4 class="font-alt" style="margin-top: 0;">Objectifs Stratégiques Ciblés (Fiche de Poste) :</h4>
                        <div style="margin-bottom: 15px;">
                            @foreach($target_labels as $targetLabel)
                            <span class="label label-default" style="display: inline-block; margin: 2px; padding: 6px 10px;">
                                <i class="fa fa-crosshairs"></i> {{ $targetLabel }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="row text-center well" style="margin: 0; padding: 15px;">
                            <div class="col-xs-6" style="border-right: 1px solid #ddd;">
                                <div class="font-alt text-muted" style="font-size: 10px;">MATURITÉ SI</div>
                                <div style="font-size: 28px; font-weight: 700;">{{ $diagnostic->global_score }}<small class="text-muted" style="font-size: 13px;">/100</small></div>
                            </div>
                            <div class="col-xs-6">
                                <div class="font-alt" style="font-size: 10px; color: var(--spesora-plum);">ADÉQUATION CIBLE</div>
                                <div style="font-size: 28px; font-weight: 700; color: var(--spesora-plum);">{{ $diagnostic->target_readiness_score }}<small class="text-muted" style="font-size: 13px;">/100</small></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="alert @if($diagnostic->target_readiness_score >= 80) alert-success @elseif($diagnostic->target_readiness_score >= 55) alert-warning @else alert-danger @endif mt-20 mb-0">
                    <strong><i class="fa fa-info-circle"></i> Synthèse SPESORA GROUP :</strong> {{ $diagnostic->executive_summary }}
                </div>
            </div>

            <!-- Radar Chart & 4 Pillars -->
            <div class="row">
                <div class="col-md-5">
                    <div class="spesora-card">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <h4 class="font-alt" style="margin: 0;">Radar d'Adéquation</h4>
                            <span class="label label-default">Gap Analysis</span>
                        </div>
                        <p class="text-muted small">Compare le niveau réel de votre organisation avec les exigences requises pour vos cibles.</p>
                        <div style="height: 280px; margin: 15px 0;">
                            <canvas id="spesoraRadarChart"></canvas>
                        </div>
                        <div class="row text-center small" style="border-top: 1px solid #eee; padding-top: 10px;">
                            <div class="col-xs-6"><span style="color: #0d47a1;">&#9679;</span> Existant Réel</div>
                            <div class="col-xs-6"><span style="color: #dc3545;">&#9679;</span> Requis pour la Cible</div>
                        </div>
                    </div>
                </div>

                <div class="col-md-7">
                    <div class="row">
                        @foreach($pillar_scores as $pCode => $p)
                        <div class="col-sm-6">
                            <div class="spesora-card">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                    <span class="label label-info">{{ $p['level'] ?? 'Modéré' }}</span>
                                    <small class="text-muted font-alt">PILIER</small>
                                </div>
                                <h5 class="font-alt" style="margin-top: 5px; margin-bottom: 12px;">{{ $p['name'] }}</h5>
                                <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 6px;">
                                    <strong style="font-size: 22px;">{{ $p['score'] }}<small class="text-muted" style="font-size: 12px;">/100</small></strong>
                                    <span class="text-muted small">Requis : <strong>{{ $p['requirement'] }}/100</strong></span>
                                </div>
                                <div class="progress" style="height: 6px; margin-bottom: 8px;">
                                    <div class="progress-bar @if(!empty($p['is_compliant'])) progress-bar-success @elseif(($p['score'] ?? 0) >= 50) progress-bar-info @else progress-bar-danger @endif"
                                         role="progressbar" style="width: {{ $p['score'] ?? 0 }}%;"></div>
                                </div>
                                <div class="small" style="display: flex; justify-content: space-between;">
                                    @if(($p['gap'] ?? 0) >= 0)
                                        <span class="text-success"><i class="fa fa-check-circle"></i> Atteint (+{{ round($p['gap'] ?? 0, 1) }} pts)</span>
                                    @else
                                        <span class="text-danger"><i class="fa fa-arrow-down"></i> Écart {{ round($p['gap'] ?? 0, 1) }} pts</span>
                                    @endif
                                    <span class="text-muted">Poids : {{ round(($p['weight'] ?? 0.25) * 100) }}%</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Recommendations Section -->
            <div class="spesora-card">
                <div class="row" style="border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 20px;">
                    <div class="col-sm-6">
                        <h4 class="font-alt" style="margin: 0;">Plan d'Action Recommandé</h4>
                        <p class="text-muted small mb-0">Fiches actions priorisées pour combler les écarts d'adéquation constatés</p>
                    </div>
                    <div class="col-sm-6 text-right">
                        <div class="btn-group btn-group-xs" role="group">
                            <button type="button" class="btn btn-default active filter-btn" onclick="filterRecs('all', this)">
                                Toutes ({{ $all_recommendations->count() }})
                            </button>
                            <button type="button" class="btn btn-default filter-btn" onclick="filterRecs('quick', this)">
                                ⚡ Quick Wins ({{ $quick_wins->count() }})
                            </button>
                            <button type="button" class="btn btn-default filter-btn" onclick="filterRecs('struct', this)">
                                🏛️ Chantiers Structurants ({{ $strategic_projects->count() }})
                            </button>
                        </div>
                    </div>
                </div>

                <div id="recsContainer">
                    @forelse($all_recommendations as $rec)
                    <div class="well rec-card" data-quick="{{ $rec->is_quick_win ? 'true' : 'false' }}" style="background: #fafafa; border-left: 4px solid @if($rec->priority === 'Critique') #d9534f @elseif($rec->priority === 'Élevée') #f0ad4e @else #5bc0de @endif;">
                        <div style="margin-bottom: 8px;">
                            <span class="label label-default">Pilier {{ $rec->pillar_code }}</span>
                            @if($rec->priority === 'Critique')
                                <span class="label label-danger">Priorité Critique</span>
                            @elseif($rec->priority === 'Élevée')
                                <span class="label label-warning">Priorité Élevée</span>
                            @else
                                <span class="label label-info">Priorité Moyenne</span>
                            @endif
                            <span class="label label-success">{{ $rec->effort_level }}</span>
                        </div>

                        <h4 class="font-alt" style="margin-top: 5px;">{{ $rec->title }}</h4>

                        <div class="row" style="margin-top: 10px;">
                            <div class="col-md-6">
                                <div style="background: #fff; padding: 10px; border: 1px solid #eee; margin-bottom: 10px;">
                                    <strong class="text-danger small" style="display: block;">CONSTAT / VULNÉRABILITÉ</strong>
                                    <span class="text-muted small">{{ $rec->diagnostic_text }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div style="background: #fff; padding: 10px; border: 1px solid #eee; margin-bottom: 10px;">
                                    <strong class="text-success small" style="display: block;">ACTION RECOMMANDÉE</strong>
                                    <span class="small">{{ $rec->action_plan }}</span>
                                </div>
                            </div>
                        </div>

                        @if($rec->impact_target_template)
                        <div class="alert alert-info" style="padding: 8px 12px; margin-bottom: 10px;">
                            <strong><i class="fa fa-bullseye"></i> Impact sur votre objectif :</strong> {{ $rec->impact_target_template }}
                        </div>
                        @endif

                        @if(!empty($rec->suggested_tools))
                        <div class="small">
                            <span class="text-muted">Solutions suggérées :</span>
                            @foreach($rec->suggested_tools as $tool)
                            <span class="label label-default">{{ $tool }}</span>
                            @endforeach
                        </div>
                        @endif
                    </div>
                    @empty
                    <div class="alert alert-info mb-0">Aucune recommandation critique identifiée. Votre niveau est optimal.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <!-- Contact CTA avec bkgrnd.png -->
    <section class="module-small bg-dark bg-spesora-plum-bkgrnd no-print">
        <div class="container">
            <div class="row">
                <div class="col-sm-8">
                    <div class="callout-text font-alt">
                        <h3 class="callout-title">Passez à l'action avec l'accompagnement SPESORA GROUP</h3>
                        <p>Nos experts vous accompagnent dans la mise en œuvre concrète de ces recommandations, le choix des solutions et la conduite du changement.</p>
                    </div>
                </div>
                <div class="col-sm-4 text-right">
                    <button type="button" class="btn btn-spesora-green btn-round" data-toggle="modal" data-target="#consultingModal" style="margin-top: 10px;">
                        <i class="fa fa-headphones"></i> Échanger avec un consultant
                    </button>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal: Envoyer le rapport par email (Bootstrap 3) -->
<div class="modal fade no-print" id="emailModal" tabindex="-1" role="dialog" aria-labelledby="emailModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ localized_route('diagnostic.send-email', ['diagnostic' => $diagnostic->uuid]) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title font-alt" id="emailModalLabel"><i class="fa fa-envelope"></i> Envoyer ce rapport par email</h4>
                </div>
                <div class="modal-body">
                    <p class="text-muted small">
                        Recevez le lien d'accès direct, la synthèse exécutive et le récapitulatif des scores de <strong>{{ $organization->name }}</strong>.
                    </p>
                    <div class="form-group">
                        <label for="recipient_email">Adresse email destinataire :</label>
                        <input type="email" class="form-control" id="recipient_email" name="email" value="{{ $organization->contact_email ?? '' }}" placeholder="exemple@entreprise.fr" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-round" data-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-d btn-round"><i class="fa fa-paper-plane"></i> Envoyer maintenant</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Demande d'accompagnement consultant (Bootstrap 3) -->
<div class="modal fade no-print" id="consultingModal" tabindex="-1" role="dialog" aria-labelledby="consultingModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ localized_route('diagnostic.request-consulting', ['diagnostic' => $diagnostic->uuid]) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title font-alt" id="consultingModalLabel"><i class="fa fa-headphones"></i> Être rappelé par SPESORA GROUP</h4>
                </div>
                <div class="modal-body">
                    <p class="text-muted small">
                        Un consultant senior SPESORA GROUP analysera vos résultats et vous contactera sous 24h pour échanger sur vos priorités.
                    </p>
                    <div class="form-group">
                        <label>Nom complet :</label>
                        <input type="text" class="form-control" name="contact_name" value="{{ $organization->contact_name ?? '' }}" required>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Email :</label>
                                <input type="email" class="form-control" name="contact_email" value="{{ $organization->contact_email ?? '' }}" required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Téléphone :</label>
                                <input type="tel" class="form-control" name="contact_phone" value="{{ $organization->contact_phone ?? '' }}" placeholder="06 12 34 56 78">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Service ou axe d'accompagnement prioritaire :</label>
                        <select class="form-control" name="service_interest">
                            <option value="Audit & Cybersécurité">Audit SI & Cybersécurité (Sauvegardes, RGPD)</option>
                            <option value="Conseil Stratégique & SDSI">Conseil Stratégique & Schéma Directeur SI</option>
                            <option value="ERP, CRM & Automatisation">ERP, CRM & Automatisation des processus</option>
                            <option value="Modernisation Matérielle & Réseau">Modernisation Matérielle & Réseau</option>
                            <option value="Formation & Conduite du Changement">Formation des équipes & Conduite du changement</option>
                            <option value="Accompagnement Global" selected>Accompagnement global sur les recommandations</option>
                        </select>
                    </div>
                    <div class="form-group mb-0">
                        <label>Précisions ou commentaire libre (facultatif) :</label>
                        <textarea class="form-control" name="message" rows="3" placeholder="Indiquez vos contraintes de calendrier ou questions particulières..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-round" data-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-spesora-green btn-round"><i class="fa fa-check-circle"></i> Transmettre ma demande</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function filterRecs(type, btn) {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const cards = document.querySelectorAll('.rec-card');
        cards.forEach(card => {
            const isQuick = card.getAttribute('data-quick') === 'true';
            if (type === 'all') card.style.display = 'block';
            else if (type === 'quick') card.style.display = isQuick ? 'block' : 'none';
            else if (type === 'struct') card.style.display = !isQuick ? 'block' : 'none';
        });
    }

    // Chart.js Radar Render
    const ctx = document.getElementById('spesoraRadarChart').getContext('2d');
    new Chart(ctx, {
        type: 'radar',
        data: {
            labels: {!! json_encode($radar['labels']) !!},
            datasets: [
                {
                    label: 'Votre Existant',
                    data: {!! json_encode($radar['current']) !!},
                    backgroundColor: 'rgba(13, 71, 161, 0.25)',
                    borderColor: 'rgb(13, 71, 161)',
                    pointBackgroundColor: 'rgb(13, 71, 161)',
                    borderWidth: 2
                },
                {
                    label: 'Requis pour vos Cibles',
                    data: {!! json_encode($radar['required']) !!},
                    backgroundColor: 'rgba(220, 53, 69, 0.15)',
                    borderColor: 'rgb(220, 53, 69)',
                    pointBackgroundColor: 'rgb(220, 53, 69)',
                    borderDash: [5, 5],
                    borderWidth: 2
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                r: {
                    min: 0,
                    max: 100,
                    ticks: { display: false, stepSize: 20 },
                    pointLabels: { font: { size: 11, weight: 'bold' }, color: '#2d3748' }
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>
@endsection
