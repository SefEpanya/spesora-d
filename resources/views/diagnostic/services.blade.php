@extends('layouts.app')

@section('title', __('spesora.nav.services') . ' • ' . __('spesora.brand.name'))
@section('navbar_class', 'navbar-transparent')

@section('content')
<!-- Titan Page Header avec bkgrnd.png -->
<section class="module bg-dark-60 about-page-header bg-spesora-plum-bkgrnd" data-background="{{ asset('assets/img/bkgrnd.png') }}">
    <div class="container">
        <div class="row">
            <div class="col-sm-8 col-sm-offset-2 text-center">
                <h1 class="module-title font-alt">{{ __('spesora.pillars_section.title') }}</h1>
                <div class="module-subtitle font-serif">{{ __('spesora.brand.tagline') }}. {{ __('spesora.about.desc') }}</div>
            </div>
        </div>
    </div>
</section>

<div class="main">
    <section class="module">
        <div class="container">
            <div class="row">
                @foreach($services as $sKey => $service)
                <div class="col-sm-6 mb-30">
                    <div class="spesora-card" style="border-top: 4px solid {{ $service['badge_color'] ?? '#582a3d' }}; height: 100%;">
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                            <span class="label label-default font-alt">{{ $service['number'] ?? '01' }}</span>
                            <i class="bi {{ $service['icon'] ?? 'bi-gear' }}" style="font-size: 24px; color: {{ $service['badge_color'] ?? '#582a3d' }};"></i>
                        </div>
                        <h3 class="font-alt" style="margin-top: 0;">{{ $service['title'] }}</h3>
                        <p class="font-serif" style="color: var(--spesora-green); margin-bottom: 12px;">{{ $service['tagline'] }}</p>
                        <p class="text-muted">{{ $service['description'] }}</p>

                        <ul class="list-unstyled text-muted small" style="margin: 15px 0 20px 0;">
                            @foreach($service['deliverables'] ?? [] as $deliv)
                            <li style="margin-bottom: 6px;"><i class="fa fa-check text-success"></i> {{ $deliv }}</li>
                            @endforeach
                        </ul>

                        <a href="{{ localized_route('diagnostic.create', ['target' => $service['target_key'] ?? '']) }}" class="btn btn-d btn-round btn-block">
                            {{ $service['cta_label'] ?? __('spesora.pillars_section.p1_cta') }} &rarr;
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <hr class="divider-w">

    <section class="module-small">
        <div class="container">
            <div class="row">
                <div class="col-sm-8 col-sm-offset-2">
                    <h2 class="module-title font-alt">{{ __('spesora.method.title') }}</h2>
                </div>
            </div>
            <div class="row multi-columns-row text-center">
                @foreach(__('spesora.method.steps') as $stepNum => $m)
                <div class="col-md-4 col-sm-6">
                    <div class="spesora-card">
                        <div class="font-alt" style="font-size: 26px; font-weight: 700; color: var(--spesora-plum);">{{ $stepNum }}</div>
                        <h4 class="font-alt">{{ $m['title'] }}</h4>
                        <p class="text-muted small mb-0">{{ $m['description'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="module-small bg-dark bg-spesora-bkgrnd">
        <div class="container">
            <div class="row">
                <div class="col-sm-8">
                    <div class="callout-text font-alt">
                        <h3 class="callout-title">{{ app()->getLocale() === 'en' ? 'Need a targeted intervention or advice?' : 'Besoin d\'une intervention ciblée ou d\'un conseil ?' }}</h3>
                        <p>{{ __('spesora.references.promise') }}</p>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="callout-btn-box">
                        <a class="btn btn-w btn-round" href="{{ localized_route('diagnostic.create') }}">
                            {{ __('spesora.hero.cta_diagnostic') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
