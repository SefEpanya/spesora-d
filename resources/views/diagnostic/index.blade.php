@extends('layouts.app')

@section('title', __('spesora.brand.name') . ' • ' . __('spesora.hero.title'))

@section('content')
<div class="container py-2">

    <!-- Hero Section avec bkgrnd.png en arrière-plan -->
    <div class="p-4 p-md-5 mb-5 rounded-4 shadow-lg position-relative overflow-hidden text-white bg-spesora-pattern">
        <div class="row align-items-center g-4">
            <div class="col-lg-8 position-relative z-1 py-2">

                <h1 class="display-4 fw-bold text-white mb-3 tracking-tight" style="line-height: 1.15;">
                    {{ __('spesora.hero.title') }}
                </h1>
                
                <p class="lead text-white-50 mb-4" style="font-size: 1.2rem;">
                    <strong>{{ __('spesora.hero.subtitle') }}</strong>
                </p>

                <div class="d-flex flex-wrap gap-3 align-items-center">
                    <a href="{{ localized_route('diagnostic.create') }}" class="btn btn-spesora-green btn-lg px-4 py-3 rounded-pill fw-bold text-white shadow-lg">
                        <i class="bi bi-speedometer2 me-2"></i> {{ __('spesora.hero.cta_diagnostic') }}
                    </a>
                </div>

                <div class="d-flex flex-wrap gap-4 mt-4 pt-3 border-top border-white border-opacity-15 text-white-50 small">
                    <div><i class="bi bi-check2-circle text-warning me-1"></i> {{ __('spesora.hero.bullet1') }}</div>
                    <div><i class="bi bi-check2-circle text-warning me-1"></i> {{ __('spesora.hero.bullet2') }}</div>
                    <div><i class="bi bi-check2-circle text-warning me-1"></i> {{ __('spesora.hero.bullet3') }}</div>
                </div>
            </div>

            <div class="col-lg-4 d-none d-lg-block position-relative z-1">
                <div class="p-4 rounded-4 bg-black bg-opacity-40 border border-white border-opacity-20 shadow-lg text-start">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="text-uppercase small fw-bold text-warning" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                            {{ __('spesora.hero.commitment_title') }}
                        </div>
                        <img src="{{ asset('assets/img/spsr.png') }}" alt="{{ __('spesora.brand.name') }}" style="height: 30px; border-radius: 6px;">
                    </div>
                    <h5 class="fw-bold text-white mb-2">{{ __('spesora.hero.commitment_h5') }}</h5>
                    <p class="text-white-50 small mb-3">
                        {{ __('spesora.hero.commitment_desc') }}
                    </p>
                    <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10 text-center">
                        <div class="fs-2 fw-bold text-warning">{{ max($totalDiagnostics ?? 0, 1) }}</div>
                        <div class="text-light small">{{ __('spesora.hero.diagnostics_count') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section: À PROPOS DE NOUS avec bkgrnd.png -->
    <div class="p-4 p-md-5 mb-5 shadow-sm bg-spesora-pattern-light border-0" id="about">
        <div class="row align-items-center">
            <div class="col-lg-12">
                <span class="text-uppercase fw-bold text-spesora-plum small" style="letter-spacing: 0.08em;">
                    {{ __('spesora.about.tag') }}
                </span>
                <h2 class="display-6 fw-bold text-dark mt-1 mb-3">{{ __('spesora.about.title') }}</h2>
                <div class="border-start border-4 border-success ps-3 mb-3">
                    <h5 class="fw-bold text-dark mb-0">
                        {{ __('spesora.about.headline') }}
                    </h5>
                </div>
                <p class="text-muted mb-4">
                    {{ __('spesora.about.desc') }}
                </p>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 border border-success border-opacity-50 h-100" style="background-color: var(--spesora-green-light);">
                            <div class="fw-bold text-success mb-1 d-flex align-items-center gap-2">
                                <i class="bi bi-eye-fill"></i> {{ __('spesora.about.vision_title') }}
                            </div>
                            <div class="small text-muted">{{ __('spesora.about.vision_desc') }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 border h-100" style="background-color: rgba(88,42,61,0.06); border-color: rgba(88,42,61,0.2) !important;">
                            <div class="fw-bold text-spesora-plum mb-1 d-flex align-items-center gap-2">
                                <i class="bi bi-shield-check"></i> {{ __('spesora.about.adoption_title') }}
                            </div>
                            <div class="small text-muted">{{ __('spesora.about.adoption_desc') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section: Ce que SPESORA apporte (4 Piliers) -->
    <div class="mb-5 pt-3" id="services">
        <div class="text-center mb-5" style="max-width: 820px; margin: 0 auto;">
            <span class="pill-badge pill-plum mb-2">{{ __('spesora.pillars_section.tag') }}</span>
            <h2 class="display-5 fw-bold text-dark">{{ __('spesora.pillars_section.title') }}</h2>
            <p class="text-muted fs-5">
                {{ __('spesora.pillars_section.subtitle') }}
            </p>
        </div>

        <div class="row g-4">
            <!-- Pilier 1 : Audit de performance (avec bkgrnd.png) -->
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 card-custom hover-lift p-4 d-flex flex-column justify-content-between text-white bg-spesora-pattern" 
                     style="border-top: 5px solid var(--spesora-green);">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="badge bg-white bg-opacity-50 text-white rounded-pill px-3 py-1">{{ __('spesora.pillars_section.p1_badge') }}</span>
                            <div class="fs-3 text-warning"><i class="bi bi-speedometer2"></i></div>
                        </div>
                        <h4 class="fw-bold mb-3 text-white">{{ __('spesora.pillars_section.p1_title') }}</h4>
                        <p class="text-white-50 small mb-4" style="line-height: 1.6;">
                            {{ __('spesora.pillars_section.p1_tagline') }}
                        </p>
                        <div class="bg-black bg-opacity-30 p-3 rounded-3 mb-4 small text-white-50 border border-white border-opacity-10">
                            <div class="text-white fw-bold mb-1" style="font-size: 0.75rem;">
                                {{ app()->getLocale() === 'en' ? 'Key highlights:' : 'Points clés :' }}
                            </div>
                            <ul class="list-unstyled mb-0 ps-0">
                                <li class="mb-1"><i class="bi bi-check2 text-warning me-1"></i> {{ __('spesora.pillars_section.p1_bullet1') }}</li>
                                <li class="mb-1"><i class="bi bi-check2 text-warning me-1"></i> {{ __('spesora.pillars_section.p1_bullet2') }}</li>
                                <li class="mb-1"><i class="bi bi-check2 text-warning me-1"></i> {{ __('spesora.pillars_section.p1_bullet3') }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pilier 2 : Intégration de logiciels -->
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 card-custom hover-lift p-4 d-flex flex-column justify-content-between border-top border-4 border-success bg-spesora-pattern-light">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">{{ __('spesora.pillars_section.p2_badge') }}</span>
                            <div class="fs-3 text-success"><i class="bi bi-grid-1x2"></i></div>
                        </div>
                        <h4 class="fw-bold mb-3 text-dark">{{ __('spesora.pillars_section.p2_title') }}</h4>
                        <p class="text-muted small mb-4" style="line-height: 1.6;">
                            {{ __('spesora.pillars_section.p2_tagline') }}
                        </p>
                        <div class="bg-light p-3 rounded-3 mb-4 small text-secondary border">
                            <div class="text-dark fw-bold mb-1" style="font-size: 0.75rem;">
                                {{ app()->getLocale() === 'en' ? 'Components:' : 'Composantes :' }}
                            </div>
                            <ul class="list-unstyled mb-0 ps-0">
                                <li class="mb-1"><i class="bi bi-arrow-right-short text-success"></i> {{ __('spesora.pillars_section.p2_bullet1') }}</li>
                                <li class="mb-1"><i class="bi bi-arrow-right-short text-success"></i> {{ __('spesora.pillars_section.p2_bullet2') }}</li>
                                <li class="mb-1"><i class="bi bi-arrow-right-short text-success"></i> {{ __('spesora.pillars_section.p2_bullet3') }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pilier 3 : Formation -->
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 card-custom hover-lift p-4 d-flex flex-column justify-content-between border-top border-4 bg-spesora-pattern-light" style="border-top-color: var(--spesora-plum) !important;">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="pill-badge pill-plum">{{ __('spesora.pillars_section.p3_badge') }}</span>
                            <div class="fs-3 text-spesora-plum"><i class="bi bi-mortarboard"></i></div>
                        </div>
                        <h4 class="fw-bold mb-3 text-dark">{{ __('spesora.pillars_section.p3_title') }}</h4>
                        <p class="text-muted small mb-4" style="line-height: 1.6;">
                            {{ __('spesora.pillars_section.p3_tagline') }}
                        </p>
                        <div class="bg-light p-3 rounded-3 mb-4 small text-secondary border">
                            <div class="text-dark fw-bold mb-1" style="font-size: 0.75rem;">
                                {{ app()->getLocale() === 'en' ? 'Programs:' : 'Programmes :' }}
                            </div>
                            <ul class="list-unstyled mb-0 ps-0">
                                <li class="mb-1"><i class="bi bi-arrow-right-short text-spesora-plum"></i> {{ __('spesora.pillars_section.p3_bullet1') }}</li>
                                <li class="mb-1"><i class="bi bi-arrow-right-short text-spesora-plum"></i> {{ __('spesora.pillars_section.p3_bullet2') }}</li>
                                <li class="mb-1"><i class="bi bi-arrow-right-short text-spesora-plum"></i> {{ __('spesora.pillars_section.p3_bullet3') }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pilier 4 : Support technique -->
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 card-custom hover-lift p-4 d-flex flex-column justify-content-between border-top border-4 border-success bg-spesora-pattern-light">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">{{ __('spesora.pillars_section.p4_badge') }}</span>
                            <div class="fs-3 text-success"><i class="bi bi-headset"></i></div>
                        </div>
                        <h4 class="fw-bold mb-3 text-dark">{{ __('spesora.pillars_section.p4_title') }}</h4>
                        <p class="text-muted small mb-4" style="line-height: 1.6;">
                            {{ __('spesora.pillars_section.p4_tagline') }}
                        </p>
                        <div class="bg-light p-3 rounded-3 mb-4 small text-secondary border">
                            <div class="text-dark fw-bold mb-1" style="font-size: 0.75rem;">
                                {{ app()->getLocale() === 'en' ? 'Support options:' : 'Modalités :' }}
                            </div>
                            <ul class="list-unstyled mb-0 ps-0">
                                <li class="mb-1"><i class="bi bi-arrow-right-short text-success"></i> {{ __('spesora.pillars_section.p4_bullet1') }}</li>
                                <li class="mb-1"><i class="bi bi-arrow-right-short text-success"></i> {{ __('spesora.pillars_section.p4_bullet2') }}</li>
                                <li class="mb-1"><i class="bi bi-arrow-right-short text-success"></i> {{ __('spesora.pillars_section.p4_bullet3') }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section: Notre Méthode en Cinq Étapes avec bkgrnd.png -->
    <div class="card card-custom p-4 p-md-5 mb-5 shadow-sm bg-spesora-pattern-light border-0" id="methode">
        <div class="text-center mb-5" style="max-width: 760px; margin: 0 auto;">
            <span class="text-uppercase fw-bold text-success small" style="letter-spacing: 0.08em;">{{ __('spesora.method.tag') }}</span>
            <h2 class="display-6 fw-bold text-dark mt-1">{{ __('spesora.method.title') }}</h2>
            <p class="text-muted">{{ __('spesora.method.subtitle') }}</p>
        </div>

        <div class="row g-3 text-center">
            @foreach(__('spesora.method.steps') as $stepNum => $m)
            <div class="col-lg col-md-4 col-sm-6">
                <div class="card p-3 h-100 border rounded-4 hover-lift d-flex flex-column justify-content-between bg-white shadow-sm">
                    <div>
                        <div class="display-6 fw-bold text-spesora-plum mb-2" style="font-family: monospace;">{{ $stepNum }}</div>
                        <h5 class="fw-bold text-dark mb-2">{{ $m['title'] }}</h5>
                        <p class="text-muted small mb-0">{{ $m['description'] }}</p>
                    </div>
                    <div class="mt-3 pt-2 border-top border-secondary border-opacity-10 text-success small fw-semibold">
                        {{ str_replace(':step', $stepNum, __('spesora.method.step_label')) }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-4 pt-2">
            <a href="{{ localized_route('diagnostic.create') }}" class="btn btn-spesora rounded-pill px-4 py-2">
                <i class="bi bi-arrow-right-circle me-1"></i> {{ __('spesora.method.cta') }}
            </a>
        </div>
    </div>

    <!-- Section: Valeurs Ajoutées & Marchés Cibles avec bkgrnd.png -->
    <div class="row g-4 mb-5">
        <!-- Valeurs Ajoutées -->
        <div class="col-lg-6">
            <div class="card card-custom p-4 h-100 bg-spesora-pattern-light">
                <span class="text-uppercase fw-bold text-spesora-plum small mb-2 d-block" style="letter-spacing: 0.08em;">{{ __('spesora.values.tag') }}</span>
                <h3 class="fw-bold mb-3 text-dark">{{ __('spesora.values.title') }}</h3>
                <div class="vstack gap-3">
                    @php
                        $valIcons = ['bi-award', 'bi-geo-alt', 'bi-lightning-charge', 'bi-people', 'bi-hand-thumbs-up'];
                    @endphp
                    @foreach(__('spesora.values.items') as $idx => $val)
                    <div class="d-flex align-items-start gap-3 p-2 rounded-3 border bg-white">
                        <div class="rounded-circle p-2 bg-spesora-green text-white fs-5 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="bi {{ $valIcons[$idx] ?? 'bi-check' }}"></i>
                        </div>
                        <div>
                            <strong class="text-dark d-block">{{ $val['title'] }}</strong>
                            <span class="text-muted small">{{ $val['description'] }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Marchés Cibles -->
        <div class="col-lg-6">
            <div class="card card-custom p-4 h-100 bg-spesora-pattern-light">
                <span class="text-uppercase fw-bold text-success small mb-2 d-block" style="letter-spacing: 0.08em;">{{ __('spesora.markets.tag') }}</span>
                <h3 class="fw-bold mb-3 text-dark">{{ __('spesora.markets.title') }}</h3>
                <div class="row g-3">
                    @php
                        $mktIcons = ['bi-building', 'bi-bank', 'bi-mortarboard', 'bi-person-badge'];
                    @endphp
                    @foreach(__('spesora.markets.items') as $idx => $mkt)
                    <div class="col-sm-6">
                        <div class="p-3 rounded-4 border h-100 hover-lift bg-white">
                            <div class="fs-2 text-spesora-plum mb-2"><i class="bi {{ $mktIcons[$idx] ?? 'bi-briefcase' }}"></i></div>
                            <h6 class="fw-bold text-dark mb-1">{{ $mkt['title'] }}</h6>
                            <p class="text-muted small mb-0">{{ $mkt['description'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-4 p-3 rounded-3 bg-white border text-center">
                    <div class="small text-muted mb-2">{{ __('spesora.markets.subtext') }}</div>
                    <a href="{{ localized_route('diagnostic.create') }}" class="btn btn-spesora btn-sm">
                        {{ __('spesora.markets.cta') }} &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bannière CTA Finale avec bkgrnd.png -->
    <div class="p-4 p-md-5 rounded-4 text-white text-center shadow-lg position-relative overflow-hidden mb-4 bg-spesora-pattern" 
         style="border-top: 4px solid #444;">
        <div class="position-relative z-1" style="max-width: 720px; margin: 0 auto;">
            <div class="pill-badge text-dark fw-bold mb-3">{{ __('spesora.banner_final.badge') }}</div>
            <h2 class="display-6 fw-bold mb-3 text-white">{{ __('spesora.banner_final.title') }}</h2>
            <p class="lead opacity-90 mb-4" style="font-size: 1.1rem;">
                {{ __('spesora.banner_final.desc') }}
            </p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="{{ localized_route('diagnostic.create') }}" class="btn btn-warning btn-lg px-4 py-3 rounded-pill fw-bold text-dark shadow">
                    <i class="bi bi-play-circle-fill me-2"></i> {{ __('spesora.banner_final.cta_diagnostic') }}
                </a>
                <a href="mailto:{{ config('spesora.support_email') }}" class="btn btn-outline-light btn-lg px-4 py-3 rounded-pill">
                    <i class="bi bi-envelope me-2"></i> {{ __('spesora.banner_final.cta_contact') }}
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
