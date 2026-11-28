@extends('layouts.app')

@section('title', __('spesora.nav.services') . ' • ' . __('spesora.brand.name') . ' · ' . __('spesora.brand.sublocation'))

@section('content')
<div class="container py-2" style="max-width: 1080px;">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3 no-print">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ localized_route('home') }}">{{ __('spesora.nav.home') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ __('spesora.nav.services') }}</li>
        </ol>
    </nav>

    <!-- Header Section avec bkgrnd.png -->
    <div class="text-center mb-5 p-4 p-md-5 rounded-4 text-white bg-spesora-pattern shadow-sm">
        <span class="pill-badge pill-green text-dark fw-bold mb-2">{{ __('spesora.brand.name') }} · {{ __('spesora.brand.sublocation') }}</span>
        <h1 class="display-5 fw-bold mt-2 text-white">{{ __('spesora.pillars_section.title') }}</h1>
        <p class="text-white-50 fs-5 mb-0" style="max-width: 780px; margin: 0 auto;">
            {{ __('spesora.brand.tagline') }}. {{ __('spesora.about.desc') }}
        </p>
    </div>

    <!-- 4 Services Detailed -->
    <div class="row g-4 mb-5">
        @foreach($services as $sKey => $service)
        <div class="col-12">
            <div class="card card-custom p-4 border-start border-5 shadow-sm bg-spesora-pattern-light">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <span class="badge rounded-circle p-2 px-3 fs-5 text-white" style="background-color: {{ $service['badge_color'] ?? '#5c2d42' }};">
                                {{ $service['number'] ?? '01' }}
                            </span>
                            <div>
                                <h3 class="fw-bold mb-0 text-dark">{{ $service['title'] }}</h3>
                                <div class="text-success fw-medium small">{{ $service['tagline'] }}</div>
                            </div>
                        </div>

                        <p class="text-muted my-3">
                            {{ $service['description'] }}
                        </p>

                        <div class="row g-2 mb-3">
                            @foreach($service['deliverables'] ?? [] as $deliv)
                            <div class="col-md-6">
                                <div class="p-2 rounded-3 small text-dark d-flex align-items-start gap-2 border bg-white">
                                    <i class="bi bi-check-circle-fill text-success mt-1"></i>
                                    <span>{{ $deliv }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end mt-3 mt-lg-0 border-start ps-lg-4">
                        <div class="p-3 rounded-4 text-center bg-white border">
                            <div class="text-muted small mb-2 text-uppercase fw-semibold" style="font-size: 0.7rem;">
                                {{ app()->getLocale() === 'en' ? 'Recommended Assessment' : 'Évaluation recommandée' }}
                            </div>
                            <div class="small text-secondary mb-3">
                                {{ app()->getLocale() === 'en' ? 'Test the maturity level of your tools and teams with our Flash diagnostic tool.' : 'Testez le niveau de maturité de vos outils et équipes avec notre outil de diagnostic Flash.' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Méthodologie en 5 étapes rappel -->
    <div class="card card-custom p-4 p-md-5 mb-5 bg-spesora-pattern-light">
        <h4 class="fw-bold text-dark text-center mb-4">{{ __('spesora.method.title') }}</h4>
        <div class="row g-3 text-center">
            @foreach(__('spesora.method.steps') as $stepNum => $m)
            <div class="col">
                <div class="p-3 rounded-3 border bg-white h-100">
                    <div class="fw-bold text-spesora-plum fs-5">{{ $stepNum }}</div>
                    <div class="fw-bold text-dark small mt-1">{{ $m['title'] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Contact Box avec bkgrnd.png -->
    <div class="p-5 rounded-4 text-white text-center shadow-lg position-relative overflow-hidden mb-4 bg-spesora-pattern">
        <div style="max-width: 680px; margin: 0 auto;">
            <h3 class="fw-bold mb-2 text-white">{{ app()->getLocale() === 'en' ? 'Need a targeted intervention or advice?' : 'Besoin d\'une intervention ciblée ou d\'un conseil ?' }}</h3>
            <p class="text-white-50 small mb-4">
                {{ __('spesora.references.promise') }}
            </p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="mailto:{{ config('spesora.support_email') }}" class="btn btn-warning rounded-pill px-4 py-2 fw-bold text-dark">
                    <i class="bi bi-envelope-fill me-1"></i> {{ __('spesora.banner_final.cta_contact') }}
                </a>
                <a href="{{ localized_route('diagnostic.create') }}" class="btn btn-outline-light rounded-pill px-4 py-2">
                    <i class="bi bi-speedometer2 me-1"></i> {{ __('spesora.hero.cta_diagnostic') }}
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
