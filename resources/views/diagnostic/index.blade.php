@extends('layouts.app')

@section('title', __('spesora.brand.name') . ' • ' . __('spesora.hero.title'))
@section('navbar_class', 'navbar-transparent')

@section('content')
<!-- Hero Section (Titan Parallax Full-Height avec bkgrnd.png) -->
<section class="home-section home-parallax home-fade home-full-height bg-dark-60 agency-page-header bg-spesora-plum-bkgrnd" id="home" data-background="{{ asset('assets/img/bkgrnd.png') }}">
    <div class="titan-caption">
        <video autoplay muted loop playsinline style="opacity: 0.8; position: absolute; width: 100%; z-index: -2;">
            <source src="{{ asset('assets/img/spesory.mp4') }}" type="video/mp4">
            Une Erreur est survenue.
        </video>
        <div class="caption-content">
            <div class="font-alt mb-20 titan-title-size-1" style="letter-spacing: 3px;">
                {{ __('spesora.brand.badge_business') }} &middot; {{ __('spesora.brand.badge_software') }}
            </div>
            <h1 class="font-alt mb-30 titan-title-size-3" style="line-height: 1.25;">
                {{ __('spesora.hero.title') }}
            </h1>
            <div class="font-serif mb-30" style="font-size: 16px; color: rgba(255,255,255,0.85);">
                {{ __('spesora.hero.subtitle') }}
            </div>
            <div style="margin-bottom: 25px;">
                <a class="btn btn-spesora-green btn-circle btn-lg" href="{{ localized_route('diagnostic.create') }}" style="margin: 5px;">
                    <i class="fa fa-tachometer"></i> {{ __('spesora.hero.cta_diagnostic') }}
                </a>
                <a class="section-scroll btn btn-border-w btn-circle btn-lg" href="#services" style="margin: 5px;">
                    {{ __('spesora.hero.cta_pillars') }}
                </a>
            </div>
            <div class="font-alt" style="font-size: 11px; letter-spacing: 1.5px; color: rgba(255,255,255,0.75);">
                <span style="margin: 0 10px;"><i class="fa fa-check text-success"></i> {{ __('spesora.hero.bullet1') }}</span>
                <span style="margin: 0 10px;"><i class="fa fa-check text-success"></i> {{ __('spesora.hero.bullet2') }}</span>
                <span style="margin: 0 10px;"><i class="fa fa-check text-success"></i> {{ __('spesora.hero.bullet3') }}</span>
            </div>
        </div>
    </div>
</section>

<div class="main">
    <!-- Section 1: 4 Piliers / Services (Titan Features 4 Columns) -->
    <section class="module" id="services">
        <div class="container">
            <div class="row">
                <div class="col-sm-8 col-sm-offset-2">
                    <h2 class="module-title font-alt">{{ __('spesora.pillars_section.title') }}</h2>
                    <div class="module-subtitle font-serif">{{ __('spesora.pillars_section.subtitle') }}</div>
                </div>
            </div>

            <div class="row multi-columns-row">
                <!-- Pilier 01 -->
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="features-item wow fadeInUp" data-wow-delay="0.1s">
                        <div class="features-icon"><span class="icon-speedometer"></span></div>
                        <h3 class="features-title font-alt">{{ __('spesora.pillars_section.p1_title') }}</h3>
                        <p>{{ __('spesora.pillars_section.p1_tagline') }}</p>
                        <ul class="list-unstyled text-muted small" style="margin-top: 12px;">
                            <li>&bull; {{ __('spesora.pillars_section.p1_bullet1') }}</li>
                            <li>&bull; {{ __('spesora.pillars_section.p1_bullet2') }}</li>
                            <li>&bull; {{ __('spesora.pillars_section.p1_bullet3') }}</li>
                        </ul>
                        <a href="{{ localized_route('diagnostic.create', ['target' => 'productivity_automation']) }}" class="btn btn-d btn-round btn-xs mt-10">
                            {{ __('spesora.pillars_section.p1_cta') }} &rarr;
                        </a>
                    </div>
                </div>

                <!-- Pilier 02 -->
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="features-item wow fadeInUp" data-wow-delay="0.2s">
                        <div class="features-icon"><span class="icon-tools-2"></span></div>
                        <h3 class="features-title font-alt">{{ __('spesora.pillars_section.p2_title') }}</h3>
                        <p>{{ __('spesora.pillars_section.p2_tagline') }}</p>
                        <ul class="list-unstyled text-muted small" style="margin-top: 12px;">
                            <li>&bull; {{ __('spesora.pillars_section.p2_bullet1') }}</li>
                            <li>&bull; {{ __('spesora.pillars_section.p2_bullet2') }}</li>
                            <li>&bull; {{ __('spesora.pillars_section.p2_bullet3') }}</li>
                        </ul>
                        <a href="{{ localized_route('diagnostic.create', ['target' => 'client_management']) }}" class="btn btn-d btn-round btn-xs mt-10">
                            {{ __('spesora.pillars_section.p2_cta') }} &rarr;
                        </a>
                    </div>
                </div>

                <!-- Pilier 03 -->
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="features-item wow fadeInUp" data-wow-delay="0.3s">
                        <div class="features-icon"><span class="icon-book-open"></span></div>
                        <h3 class="features-title font-alt">{{ __('spesora.pillars_section.p3_title') }}</h3>
                        <p>{{ __('spesora.pillars_section.p3_tagline') }}</p>
                        <ul class="list-unstyled text-muted small" style="margin-top: 12px;">
                            <li>&bull; {{ __('spesora.pillars_section.p3_bullet1') }}</li>
                            <li>&bull; {{ __('spesora.pillars_section.p3_bullet2') }}</li>
                            <li>&bull; {{ __('spesora.pillars_section.p3_bullet3') }}</li>
                        </ul>
                        <a href="{{ localized_route('diagnostic.create', ['target' => 'process_digitization']) }}" class="btn btn-d btn-round btn-xs mt-10">
                            {{ __('spesora.pillars_section.p3_cta') }} &rarr;
                        </a>
                    </div>
                </div>

                <!-- Pilier 04 -->
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="features-item wow fadeInUp" data-wow-delay="0.4s">
                        <div class="features-icon"><span class="icon-lifesaver"></span></div>
                        <h3 class="features-title font-alt">{{ __('spesora.pillars_section.p4_title') }}</h3>
                        <p>{{ __('spesora.pillars_section.p4_tagline') }}</p>
                        <ul class="list-unstyled text-muted small" style="margin-top: 12px;">
                            <li>&bull; {{ __('spesora.pillars_section.p4_bullet1') }}</li>
                            <li>&bull; {{ __('spesora.pillars_section.p4_bullet2') }}</li>
                            <li>&bull; {{ __('spesora.pillars_section.p4_bullet3') }}</li>
                        </ul>
                        <a href="{{ localized_route('diagnostic.create', ['target' => 'cybersecurity']) }}" class="btn btn-d btn-round btn-xs mt-10">
                            {{ __('spesora.pillars_section.p4_cta') }} &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 2: À Propos (Titan Split Side-Image avec bkgrnd.png & spsr.png) -->
    <section class="module pt-0 pb-0" id="about">
        <div class="row position-relative m-0">
            <div class="col-xs-12 col-md-6 side-image bg-spesora-plum-grid" data-background="{{ asset('assets/img/grid.jpg') }}" style="display: flex; align-items: center; justify-content: center; padding: 60px 30px;">
                <div class="text-center" style="color: #fff; max-width: 420px; background: rgba(0,0,0,0.45); padding: 35px; border-radius: 4px; border: 1px solid rgba(255,255,255,0.15);">
                    <div class="font-alt" style="font-size: 18px; letter-spacing: 2px; color: #facc15; margin-bottom: 8px;">{{ __('spesora.hero.commitment_title') }}</div>
                    <h4 class="font-alt" style="color: #fff; margin-bottom: 12px;">{{ __('spesora.hero.commitment_h5') }}</h4>
                    <p style="color: rgba(255,255,255,0.8); font-size: 13px; margin-bottom: 20px;">{{ __('spesora.hero.commitment_desc') }}</p>
                    <div style="border-top: 1px solid rgba(255,255,255,0.15); padding-top: 15px;">
                        <span style="font-size: 28px; font-weight: 700; color: #4ade80;">{{ max($totalDiagnostics ?? 0, 1) }}</span>
                        <div class="font-alt" style="font-size: 11px; letter-spacing: 1px; color: rgba(255,255,255,0.75);">{{ __('spesora.hero.diagnostics_count') }}</div>
                    </div>
                </div>
            </div>

            <div class="col-xs-12 col-md-6 col-md-offset-6 side-image-text">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="font-alt" style="font-size: 11px; letter-spacing: 2px; color: var(--spesora-green); margin-bottom: 6px;">{{ __('spesora.about.tag') }}</div>
                        <h2 class="module-title font-alt align-left">{{ __('spesora.about.title') }}</h2>
                        <div class="module-subtitle font-serif align-left" style="margin-bottom: 20px;">
                            {{ __('spesora.about.headline') }}
                        </div>
                        <p>{{ __('spesora.about.desc') }}</p>

                        <div class="row mt-20">
                            <div class="col-sm-6">
                                <div class="alt-features-item mt-10">
                                    <div class="alt-features-icon"><span class="icon-focus"></span></div>
                                    <h3 class="alt-features-title font-alt">{{ __('spesora.about.vision_title') }}</h3>
                                    {{ __('spesora.about.vision_desc') }}
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="alt-features-item mt-10">
                                    <div class="alt-features-icon"><span class="icon-shield"></span></div>
                                    <h3 class="alt-features-title font-alt">{{ __('spesora.about.adoption_title') }}</h3>
                                    {{ __('spesora.about.adoption_desc') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 3: Notre Méthode en Cinq Étapes -->
    <section class="module" id="methode">
        <div class="container">
            <div class="row">
                <div class="col-sm-8 col-sm-offset-2">
                    <h2 class="module-title font-alt">{{ __('spesora.method.title') }}</h2>
                    <div class="module-subtitle font-serif">{{ __('spesora.method.subtitle') }}</div>
                </div>
            </div>

            <div class="row multi-columns-row">
                @php
                    $stepIcons = ['01' => 'icon-magnifying-glass', '02' => 'icon-lightbulb', '03' => 'icon-gears', '04' => 'icon-presentation', '05' => 'icon-lifesaver'];
                @endphp
                @foreach(__('spesora.method.steps') as $stepNum => $m)
                <div class="col-md-4 col-sm-6 col-xs-12">
                    <div class="alt-features-item wow fadeInUp" data-wow-delay="0.{{ $loop->iteration }}s">
                        <div class="alt-features-icon"><span class="{{ $stepIcons[$stepNum] ?? 'icon-layers' }}"></span></div>
                        <h3 class="alt-features-title font-alt">{{ $stepNum }}. {{ $m['title'] }}</h3>
                        <p>{{ $m['description'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="row mt-30">
                <div class="col-sm-12 text-center">
                    <a href="{{ localized_route('diagnostic.create') }}" class="btn btn-d btn-round btn-lg">
                        <i class="fa fa-arrow-circle-right"></i> {{ __('spesora.method.cta') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 4: Callout Dark Banner avec bkgrnd.png -->
    <section class="module-small bg-dark bg-spesora-bkgrnd">
        <div class="container">
            <div class="row">
                <div class="col-sm-8">
                    <div class="callout-text font-alt">
                        <h3 class="callout-title">{{ __('spesora.banner_final.title') }}</h3>
                        <p>{{ __('spesora.banner_final.desc') }}</p>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="callout-btn-box">
                        <a class="btn btn-w btn-round" href="{{ localized_route('diagnostic.create') }}">
                            <i class="fa fa-play-circle"></i> {{ __('spesora.banner_final.cta_diagnostic') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 5: Références (Titan Parallax Dark Section avec bkgrnd.png) -->
    <section class="module bg-dark-60 parallax-bg bg-spesora-plum-bkgrnd" id="references" data-background="{{ asset('assets/img/bkgrnd.png') }}">
        <div class="container">
            <div class="row">
                <div class="col-sm-8 col-sm-offset-2">
                    <h2 class="module-title font-alt">{{ __('spesora.references.title') }}</h2>
                    <div class="module-subtitle font-serif" style="color: rgba(255,255,255,0.85);">
                        {{ __('spesora.references.intro') }}
                    </div>
                </div>
            </div>

            <div class="row multi-columns-row">
                @foreach(__('spesora.references.projects') as $proj)
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="content-box" style="background: rgba(0,0,0,0.42); padding: 25px; border: 1px solid rgba(255,255,255,0.12); min-height: 190px;">
                        <div class="content-box-image" style="margin-bottom: 12px;">
                            <span class="label label-warning font-alt">{{ $proj['clients'] }}</span>
                        </div>
                        <h5 class="content-box-title font-alt" style="color: #fff;">{{ $proj['title'] }}</h5>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="row mt-30">
                <div class="col-sm-12 text-center">
                    <p class="font-serif" style="color: rgba(255,255,255,0.9); font-size: 15px; margin-bottom: 15px;">
                        {{ __('spesora.references.promise') }}
                    </p>
                    <a href="mailto:{{ config('spesora.support_email') }}?subject=Mission" class="btn btn-border-w btn-round">
                        {{ __('spesora.references.cta') }} &rarr;
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 6: Valeurs Ajoutées & Marchés Cibles -->
    <section class="module" id="valeurs">
        <div class="container">
            <div class="row">
                <!-- Valeurs Ajoutées -->
                <div class="col-sm-6">
                    <h4 class="font-alt mb-30">{{ __('spesora.values.title') }}</h4>
                    <div class="panel-group" id="valuesAccordion">
                        @foreach(__('spesora.values.items') as $idx => $val)
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title font-alt">
                                    <a data-toggle="collapse" data-parent="#valuesAccordion" href="#val{{ $idx }}" class="{{ $idx > 0 ? 'collapsed' : '' }}">
                                        {{ $val['title'] }}
                                    </a>
                                </h4>
                            </div>
                            <div class="panel-collapse collapse {{ $idx === 0 ? 'in' : '' }}" id="val{{ $idx }}">
                                <div class="panel-body">{{ $val['description'] }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Marchés Cibles & Engagements -->
                <div class="col-sm-6">
                    <h4 class="font-alt mb-30">{{ __('spesora.markets.title') }}</h4>
                    <div class="row">
                        @php
                            $mktIcons = ['icon-briefcase', 'icon-global', 'icon-book-open', 'icon-profile-male'];
                        @endphp
                        @foreach(__('spesora.markets.items') as $idx => $mkt)
                        <div class="col-sm-6">
                            <div class="alt-features-item mt-10">
                                <div class="alt-features-icon"><span class="{{ $mktIcons[$idx] ?? 'icon-layers' }}"></span></div>
                                <h3 class="alt-features-title font-alt">{{ $mkt['title'] }}</h3>
                                <p>{{ $mkt['description'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="mt-20">
                        <a href="{{ localized_route('diagnostic.create') }}" class="btn btn-d btn-round btn-block">
                            {{ __('spesora.markets.cta') }} &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <hr class="divider-w">

    <!-- Section 7: Mission & Vision -->
    <section class="module-small" id="engagements">
        <div class="container">
            <div class="row">
                <div class="col-sm-8 col-sm-offset-2">
                    <h2 class="module-title font-alt">{{ __('spesora.engagements.title') }}</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6">
                    <div class="spesora-card" style="border-left: 4px solid var(--spesora-plum);">
                        <span class="label label-default font-alt">{{ __('spesora.engagements.mission_label') }}</span>
                        <h4 class="font-alt mt-10">{{ __('spesora.engagements.mission_title') }}</h4>
                        <p class="text-muted mb-0">{{ __('spesora.engagements.mission_desc') }}</p>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="spesora-card" style="border-left: 4px solid var(--spesora-green);">
                        <span class="label label-success font-alt">{{ __('spesora.engagements.vision_label') }}</span>
                        <h4 class="font-alt mt-10">{{ __('spesora.engagements.vision_title') }}</h4>
                        <p class="text-muted mb-0">{{ __('spesora.engagements.vision_desc') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
