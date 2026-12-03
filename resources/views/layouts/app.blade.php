<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="ltr" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $isEn = app()->getLocale() === 'en';
        $rawTitle = trim($__env->yieldContent('title'));
        $seoTitle = $rawTitle ? html_entity_decode($rawTitle, ENT_QUOTES, 'UTF-8') : __('spesora.brand.name') . ' • ' . __('spesora.brand.full_title');
        $defaultMetaDesc = $isEn
            ? 'SPESORA GROUP (Douala, Cameroon): Digital transformation, capacity building, performance audit, software integration, professional training, and technical support.'
            : 'SPESORA GROUP (Douala, Cameroun) : Transformation numérique, renforcement des capacités, audit de performance, intégration de logiciels, formation professionnelle et support technique.';
        $defaultMetaKeywords = $isEn
            ? 'SPESORA GROUP, Douala, Cameroon, digital transformation, performance audit, software integration, professional training, technical support, IT diagnostic'
            : 'SPESORA GROUP, Douala, Cameroun, transformation numérique, audit de performance, intégration de logiciels, formation professionnelle, support technique, diagnostic flash';
        $seoDescription = trim($__env->yieldContent('meta_description')) ?: $defaultMetaDesc;
        $seoKeywords = trim($__env->yieldContent('meta_keywords')) ?: $defaultMetaKeywords;
        $seoRobots = trim($__env->yieldContent('meta_robots')) ?: 'index, follow';
        $seoImage = asset('assets/img/spsr.png');
    @endphp
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="keywords" content="{{ $seoKeywords }}">
    <meta name="author" content="SPESORA GROUP · Douala, Cameroun">
    <meta name="robots" content="{{ $seoRobots }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="alternate" hreflang="fr" href="{{ switch_locale_url('fr') }}">
    <link rel="alternate" hreflang="en" href="{{ switch_locale_url('en') }}">
    <link rel="alternate" hreflang="x-default" href="{{ switch_locale_url('fr') }}">

    <!-- Open Graph & Social Meta -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ __('spesora.brand.name') }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="{{ $isEn ? 'en_US' : 'fr_FR' }}">
    <meta property="og:locale:alternate" content="{{ $isEn ? 'fr_FR' : 'en_US' }}">
    <meta property="og:image" content="{{ $seoImage }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoImage }}">

    <!-- Structured Data (Schema.org JSON-LD) -->
    @php
        $schemaOrg = [
            '@context' => 'https://schema.org',
            '@type' => 'ProfessionalService',
            'name' => 'SPESORA GROUP',
            'url' => url('/'),
            'logo' => $seoImage,
            'image' => $seoImage,
            'email' => config('spesora.support_email', 'contact@spesora.cm'),
            'description' => $seoDescription,
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Douala',
                'addressCountry' => 'CM',
            ],
            'areaServed' => ['CM', 'International'],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($schemaOrg, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @yield('structured_data')

    <link rel="icon" type="image/png" href="{{ asset('assets/img/spsr.png') }}">

    <!-- Theme detection anti-FOUC -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('spesora_theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
        })();
    </script>

    <!-- Titan Default Stylesheets (Bootstrap 3.3 + Fonts + Icons + Plugins) -->
    <link href="{{ asset('titan/lib/bootstrap/dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Roboto+Condensed:400,700" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Volkhov:400i" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800" rel="stylesheet">
    <link href="{{ asset('titan/lib/animate.css/animate.css') }}" rel="stylesheet">
    <link href="{{ asset('titan/lib/components-font-awesome/css/font-awesome.min.css') }}" rel="stylesheet">
    <link href="{{ asset('titan/lib/et-line-font/et-line-font.css') }}" rel="stylesheet">
    <link href="{{ asset('titan/lib/flexslider/flexslider.css') }}" rel="stylesheet">
    <link href="{{ asset('titan/lib/owl.carousel/dist/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('titan/lib/owl.carousel/dist/assets/owl.theme.default.min.css') }}" rel="stylesheet">
    <link href="{{ asset('titan/lib/magnific-popup/dist/magnific-popup.css') }}" rel="stylesheet">
    <link href="{{ asset('titan/lib/simple-text-rotator/simpletextrotator.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Titan Main Stylesheet -->
    <link href="{{ asset('titan/css/style.css') }}" rel="stylesheet">
    <link id="color-scheme" href="{{ asset('titan/css/colors/default.css') }}" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --spesora-plum: #582a3d;
            --spesora-green: #2e7d32;
            --spesora-bg-img: url('{{ asset('assets/img/bkgrnd.png') }}');
            --spesora-bg-business: url('{{ asset('assets/img/hand.png') }}');
            --spesora-bg-grid: url('{{ asset('assets/img/grid.jpg') }}');
        }

        /* Navbar Logo & Controls */
        .navbar-custom .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-top: 8px;
            padding-bottom: 8px;
        }
        .brand-logo-img {
            height: 70%;
            width: auto;
            border-radius: 4px;
            object-fit: cover;
        }
        .nav-utility-btn {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #fff;
            border-radius: 3px;
            padding: 4px 10px;
            font-size: 11px;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-top: 10px;
            margin-left: 8px;
            display: inline-block;
            transition: all 0.2s ease;
        }
        .nav-utility-btn:hover, .nav-utility-btn:focus {
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            text-decoration: none;
        }

        /* Arrière-plan bkgrnd.png pour les sections principales */
        .bg-spesora-bkgrnd {
            background-image: linear-gradient(rgba(17, 14, 18, 0.72), rgba(17, 14, 18, 0.80)), var(--spesora-bg-img) !important;
            background-repeat: repeat !important;
            background-size: auto, 420px !important;
            background-position: center !important;
        }

        .bg-spesora-plum-bkgrnd {
            background-image: linear-gradient(135deg, rgba(58, 22, 37, 0.84) 0%, rgba(88, 42, 61, 0.82) 55%, rgba(20, 12, 18, 0.90) 100%), var(--spesora-bg-img) !important;
            background-repeat: repeat !important;
            background-size: auto, 420px !important;
            background-position: center !important;
        }

        .bg-spesora-plum-business {
            background-image: linear-gradient(135deg, rgba(58, 22, 37, 0.84) 0%, rgba(88, 42, 61, 0.82) 55%, rgba(20, 12, 18, 0.90) 100%), var(--spesora-bg-business) !important;
            background-repeat: no-repeat !important;
            background-size: auto, 420px !important;
            background-position: center !important;
        }

        .bg-spesora-plum-grid {
            background-image: linear-gradient(135deg, rgba(58, 22, 37, 0.84) 0%, rgba(88, 150, 61, 0.82) 55%, rgba(20, 12, 18, 0.90) 100%), var(--spesora-bg-grid) !important;
            background-repeat: no-repeat !important;
            background-size: cover !important;
            background-position: center !important;
        }
        /* Utilitaires compatibilité et espacement */
        .mt-10 { margin-top: 10px; }
        .mt-20 { margin-top: 20px; }
        .mt-30 { margin-top: 30px; }
        .mb-10 { margin-bottom: 10px; }
        .mb-20 { margin-bottom: 20px; }
        .mb-30 { margin-bottom: 30px; }
        .mb-40 { margin-bottom: 40px; }
        .pt-80 { padding-top: 80px; }
        .pb-80 { padding-bottom: 80px; }
        .p-20 { padding: 20px; }
        .p-30 { padding: 30px; }

        .btn-spesora-green {
            background-color: var(--spesora-green);
            color: #fff !important;
            border: 1px solid var(--spesora-green);
        }
        .btn-spesora-green:hover {
            background-color: #236327;
            border-color: #236327;
        }

        .spesora-card {
            background: #fff;
            border: 1px solid #eaeaea;
            padding: 25px;
            margin-bottom: 25px;
            border-radius: 2px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
        }

        /* Dark Mode Overrides pour Titan */
        [data-bs-theme="dark"] body,
        [data-bs-theme="dark"] .main,
        [data-bs-theme="dark"] .module {
            background-color: #101010;
            color: #e2dce6;
        }
        [data-bs-theme="dark"] .module-title,
        [data-bs-theme="dark"] h1, [data-bs-theme="dark"] h2, [data-bs-theme="dark"] h3,
        [data-bs-theme="dark"] h4, [data-bs-theme="dark"] h5, [data-bs-theme="dark"] h6,
        [data-bs-theme="dark"] .features-title,
        [data-bs-theme="dark"] .alt-features-title {
            color: #f6f2f8;
        }
        [data-bs-theme="dark"] .module-subtitle,
        [data-bs-theme="dark"] .text-muted {
            color: #a89eb0 !important;
        }
        [data-bs-theme="dark"] .spesora-card,
        [data-bs-theme="dark"] .panel-default,
        [data-bs-theme="dark"] .panel-default > .panel-heading,
        [data-bs-theme="dark"] .well,
        [data-bs-theme="dark"] .modal-content {
            background-color: #1d1924 !important;
            border-color: #332939 !important;
            color: #e2dce6 !important;
        }
        [data-bs-theme="dark"] .panel-default > .panel-heading a {
            color: #f6f2f8;
        }
        [data-bs-theme="dark"] .form-control {
            background-color: #14111a;
            border-color: #3b3042;
            color: #f6f2f8;
        }
        [data-bs-theme="dark"] .table > thead > tr > th,
        [data-bs-theme="dark"] .table > tbody > tr > td {
            border-color: #332939;
            color: #e2dce6;
        }
        [data-bs-theme="dark"] .table-hover > tbody > tr:hover {
            background-color: #262030;
        }
        [data-bs-theme="dark"] hr.divider-w {
            border-top-color: #332939;
        }
        [data-bs-theme="dark"] .side-image-text {
            background-color: #191520;
            color: #e2dce6;
        }
        [data-bs-theme="dark"] .breadcrumb {
            background-color: #1d1924;
        }

        /* Responsive : Tablette & Mobile */
        html, body {
            overflow-x: hidden;
            max-width: 100%;
        }

        .home-section .titan-caption video {
            position: absolute !important;
            top: 50%;
            left: 50%;
            min-width: 100%;
            min-height: 100%;
            width: auto !important;
            height: auto !important;
            transform: translate(-50%, -50%);
            object-fit: cover;
            z-index: -2;
        }

        /* Tablette (<= 991px) */
        @media (max-width: 991px) {
            .navbar-custom .nav > li > a {
                padding: 15px 7px;
                font-size: 10px;
                letter-spacing: 1px;
            }
            .nav-utility-btn {
                padding: 4px 7px;
                font-size: 10px;
                margin-left: 4px;
            }
            .titan-title-size-3 {
                font-size: 34px !important;
                letter-spacing: 4px !important;
            }
            .module {
                padding: 75px 0;
            }
            .module-small {
                padding: 45px 0;
            }
            .side-image {
                position: relative !important;
                height: auto !important;
                min-height: 260px;
                width: 100% !important;
                padding: 45px 20px !important;
            }
            .side-image-text {
                padding: 40px 25px !important;
                margin-left: 0 !important;
            }
            #references .content-box {
                min-height: 160px !important;
                margin-bottom: 20px;
            }
        }

        /* Mobile (<= 767px) */
        @media (max-width: 767px) {
            .navbar-custom .container {
                padding: 4px 15px !important;
            }
            .navbar-custom .navbar-brand {
                height: 50px;
                padding: 6px 0;
            }
            .brand-logo-img {
                height: 34px !important;
                max-height: 34px !important;
                width: auto;
            }
            .navbar-custom .navbar-collapse {
                max-height: 82vh;
                overflow-y: auto;
                border-top: 1px solid rgba(255, 255, 255, 0.12);
                padding-bottom: 15px;
            }
            .navbar-custom .navbar-nav {
                margin: 8px 0;
            }
            .navbar-custom .nav > li > a {
                padding: 10px 15px !important;
                font-size: 12px !important;
            }
            .nav-utility-btn {
                margin: 8px 15px 4px !important;
                display: inline-block;
            }

            /* Hero Mobile */
            .home-section.home-full-height {
                min-height: 100vh;
                height: auto !important;
                padding: 85px 0 55px;
                display: flex;
                align-items: center;
            }
            .home-section .titan-caption {
                position: relative !important;
                height: auto !important;
                display: block !important;
            }
            .home-section .caption-content {
                padding: 20px 15px !important;
            }
            .titan-title-size-1 {
                font-size: 11px !important;
                letter-spacing: 1.5px !important;
                margin-bottom: 12px !important;
            }
            .titan-title-size-3 {
                font-size: 24px !important;
                letter-spacing: 2px !important;
                line-height: 1.3 !important;
                margin-bottom: 16px !important;
            }
            .home-section .caption-content .font-serif {
                font-size: 14px !important;
                margin-bottom: 20px !important;
            }
            .home-section .caption-content .font-alt span {
                display: block;
                margin: 5px 0 !important;
            }

            /* Sections & Titres */
            .module {
                padding: 50px 0 !important;
            }
            .module-small {
                padding: 35px 0 !important;
            }
            .module-title {
                font-size: 22px !important;
                letter-spacing: 2px !important;
            }
            .module-subtitle {
                font-size: 14px !important;
                margin-bottom: 30px !important;
            }
            .about-page-header {
                padding: 85px 0 35px !important;
            }
            .about-page-header .text-right {
                text-align: left !important;
                margin-top: 15px;
                padding-top: 0 !important;
            }
            .about-page-header .btn {
                margin: 4px 4px 4px 0 !important;
            }

            /* Cartes, Piliers, Callout & Références */
            .features-item {
                margin-bottom: 30px;
                padding: 0 10px;
            }
            .alt-features-item {
                margin-top: 25px !important;
            }
            .spesora-card {
                padding: 18px 15px !important;
                margin-bottom: 18px !important;
            }
            .callout-text {
                text-align: center;
                margin-bottom: 18px;
            }
            .callout-btn-box {
                text-align: center;
            }
            #references .content-box {
                min-height: auto !important;
                padding: 20px !important;
            }

            /* Formulaires, Boutons & Rapport */
            .btn-lg {
                font-size: 12px !important;
                padding: 11px 18px !important;
                white-space: normal !important;
                line-height: 1.4 !important;
            }
            form .text-right {
                text-align: center !important;
                margin-top: 15px;
            }
            form .text-right .btn {
                width: 100%;
            }
            .btn-group.btn-group-xs {
                display: flex;
                flex-wrap: wrap;
                gap: 4px;
                margin-top: 10px;
            }
            .btn-group.btn-group-xs .btn {
                float: none;
                border-radius: 3px !important;
            }
            .table-responsive {
                border: 0;
            }

            /* Footer Mobile */
            .module-small.bg-dark .widget {
                margin-bottom: 30px;
            }
            .footer .copyright,
            .footer .footer-social-links {
                text-align: center !important;
                float: none !important;
            }
            .footer .footer-social-links {
                margin-top: 10px;
            }
        }

        /* Petit Mobile (<= 480px) */
        @media (max-width: 480px) {
            .titan-title-size-3 {
                font-size: 20px !important;
                letter-spacing: 1px !important;
            }
            .home-section .caption-content .btn-lg {
                display: block;
                width: 100%;
                margin: 8px 0 !important;
            }
            #spesoraRadarChart {
                max-height: 220px !important;
            }
        }

        @media print {
            .no-print, .navbar-custom, .footer, .scroll-up, .page-loader {
                display: none !important;
            }
            .main {
                margin-top: 0 !important;
            }
        }
    </style>
    @yield('styles')
</head>
<body data-spy="scroll" data-target=".onpage-navigation" data-offset="60">
    <main>
        <div class="page-loader">
            <div class="loader">Loading...</div>
        </div>

        <!-- Titan Navigation Header -->
        <nav class="navbar navbar-custom navbar-fixed-top @yield('navbar_class', '')" role="navigation">
            <div class="container" style="padding:1%;">
                <div class="navbar-header">
                    <button class="navbar-toggle" type="button" data-toggle="collapse" data-target="#custom-collapse">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <a class="navbar-brand" href="{{ localized_route('home') }}">
                        <img src="{{ asset('assets/img/spesora.png') }}" alt="{{ __('spesora.brand.name') }}" class="brand-logo-img">
                    </a>
                </div>

                <div class="collapse navbar-collapse" id="custom-collapse">
                    <ul class="nav navbar-nav navbar-right">
                        <li>
                            <a href="{{ localized_route('home') }}">{{ __('spesora.nav.home') }}</a>
                        </li>
                        <li>
                            <a href="{{ localized_route('home') }}#services">{{ __('spesora.nav.pillars') }}</a>
                        </li>
                        <li>
                            <a href="{{ localized_route('home') }}#methode">{{ __('spesora.nav.method') }}</a>
                        </li>
                        <li>
                            <a href="{{ localized_route('home') }}#references">{{ __('spesora.nav.references') }}</a>
                        </li>
                        <li>
                            <a href="{{ localized_route('services') }}">{{ __('spesora.nav.services') }}</a>
                        </li>
                        <li>
                            <a href="{{ localized_route('diagnostic.create') }}" style="color: #6ee7b7; font-weight: 700;">
                                <i class="fa fa-tachometer"></i> {{ __('spesora.nav.launch_diagnostic') }}
                            </a>
                        </li>
                        <!-- <li>
                            <a href="{{ localized_route('admin.dashboard') }}" title="{{ __('spesora.nav.consultant_area') }}">
                                <i class="fa fa-lock"></i> Admin
                            </a>
                        </li> -->
                        <li>
                            <button type="button" id="themeToggleBtn" class="nav-utility-btn" title="{{ __('spesora.nav.theme_toggle') }}" aria-label="{{ __('spesora.nav.theme_toggle') }}">
                                <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
                            </button>
                        </li>
                        <li>
                            @if(app()->getLocale() === 'en')
                                <a href="{{ switch_locale_url('fr') }}" class="nav-utility-btn" title="Français">
                                    <i class="fa fa-globe"></i> EN &rarr; FR
                                </a>
                            @else
                                <a href="{{ switch_locale_url('en') }}" class="nav-utility-btn" title="English (/en)">
                                    <i class="fa fa-globe"></i> FR &rarr; EN
                                </a>
                            @endif
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Flash Alerts (if any) -->
        @if(session('success') || session('error') || $errors->any())
            <div class="container no-print" style="margin-top: 75px; margin-bottom: -45px; position: relative; z-index: 20;">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <i class="fa fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <i class="fa fa-exclamation-triangle"></i> {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <strong><i class="fa fa-times-circle"></i> Veuillez corriger les erreurs ci-dessous :</strong>
                        <ul class="mb-0" style="margin-top: 5px;">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif

        @yield('content')

        <!-- Titan Footer Widgets avec bkgrnd.png et logo spsr.png -->
        <div class="module-small bg-dark bg-spesora-bkgrnd no-print">
            <div class="container">
                <div class="row">
                    <div class="col-sm-3">
                        <div class="widget">
                            <div style="display: flex; align-items: self-start; gap: 10px; margin-bottom: 12px; height:50px;">
                                <img src="{{ asset('assets/img/spesora.png') }}" alt="{{ __('spesora.brand.name') }}" class="brand-logo-img">
                            </div>
                            <p>{{ __('spesora.footer.desc') }}</p>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="widget">
                            <h5 class="widget-title font-alt">{{ __('spesora.footer.what_we_bring') }}</h5>
                            <ul class="icon-list">
                                <li><a href="{{ localized_route('home') }}#services">{{ __('spesora.pillars_section.p1_title') }}</a></li>
                                <li><a href="{{ localized_route('home') }}#services">{{ __('spesora.pillars_section.p2_title') }}</a></li>
                                <li><a href="{{ localized_route('home') }}#services">{{ __('spesora.pillars_section.p3_title') }}</a></li>
                                <li><a href="{{ localized_route('home') }}#services">{{ __('spesora.pillars_section.p4_title') }}</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="widget">
                            <h5 class="widget-title font-alt">{{ __('spesora.footer.clients_title') }}</h5>
                            <ul class="icon-list">
                                <li><strong>NUMIAS SARL</strong></li>
                                <li><strong>TITAN DYNAMICS LLC BROKERS</strong></li>
                                <li style="margin-top: 8px; opacity: 0.75;"><em>{{ __('spesora.footer.clients_quote') }}</em></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="widget">
                            <h5 class="widget-title font-alt">{{ __('spesora.footer.diagnostic_box_title') }}</h5>
                            <p>{{ __('spesora.footer.diagnostic_box_desc') }}</p>
                            <p>{{ __('spesora.brand.sublocation') }}<br>Email: <a href="mailto:{{ config('spesora.support_email', 'contact@spesora.cm') }}">{{ config('spesora.support_email', 'contact@spesora.cm') }}</a></p>
                            <a href="{{ localized_route('diagnostic.create') }}" class="btn btn-border-w btn-round btn-sm">
                                <i class="fa fa-play-circle"></i> {{ __('spesora.footer.diagnostic_box_cta') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <hr class="divider-d no-print">

        <footer class="footer bg-dark no-print">
            <div class="container">
                <div class="row">
                    <div class="col-sm-6">
                        <p class="copyright font-alt">&copy; {{ date('Y') }}&nbsp;<a href="{{ localized_route('home') }}">{{ __('spesora.brand.name') }}</a> · {{ __('spesora.brand.sublocation') }} — {{ __('spesora.footer.rights') }}</p>
                    </div>
                    <div class="col-sm-6">
                        <div class="footer-social-links">
                            <a href="{{ localized_route('home') }}" title="Site web"><i class="fa fa-globe"></i></a>
                            <a href="mailto:{{ config('spesora.support_email', 'contact@spesora.cm') }}" title="Email"><i class="fa fa-envelope"></i></a>
                            <a href="{{ localized_route('diagnostic.create') }}" title="Diagnostic"><i class="fa fa-tachometer"></i></a>
                            <a href="{{ localized_route('admin.dashboard') }}" title="Admin"><i class="fa fa-shield"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>

        <div class="scroll-up no-print"><a href="#totop"><i class="fa fa-angle-double-up"></i></a></div>
    </main>

    <!-- Titan JavaScripts -->
    <script src="{{ asset('titan/lib/jquery/dist/jquery.js') }}"></script>
    <script src="{{ asset('titan/lib/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('titan/lib/wow/dist/wow.js') }}"></script>
    <script src="{{ asset('titan/lib/jquery.mb.ytplayer/dist/jquery.mb.YTPlayer.js') }}"></script>
    <script src="{{ asset('titan/lib/isotope/dist/isotope.pkgd.js') }}"></script>
    <script src="{{ asset('titan/lib/imagesloaded/imagesloaded.pkgd.js') }}"></script>
    <script src="{{ asset('titan/lib/flexslider/jquery.flexslider.js') }}"></script>
    <script src="{{ asset('titan/lib/owl.carousel/dist/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('titan/lib/smoothscroll.js') }}"></script>
    <script src="{{ asset('titan/lib/magnific-popup/dist/jquery.magnific-popup.js') }}"></script>
    <script src="{{ asset('titan/lib/simple-text-rotator/jquery.simple-text-rotator.min.js') }}"></script>
    <script src="{{ asset('titan/js/plugins.js') }}"></script>
    <script src="{{ asset('titan/js/main.js') }}"></script>

    <!-- Dark Mode Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const themeToggleBtn = document.getElementById('themeToggleBtn');
            const themeIcon = document.getElementById('themeIcon');

            function applyTheme(theme) {
                document.documentElement.setAttribute('data-bs-theme', theme);
                localStorage.setItem('spesora_theme', theme);

                if (themeIcon) {
                    themeIcon.className = (theme === 'dark') ? 'bi bi-sun-fill text-warning' : 'bi bi-moon-stars-fill';
                }
            }

            const currentTheme = document.documentElement.getAttribute('data-bs-theme') || 'light';
            applyTheme(currentTheme);

            if (themeToggleBtn) {
                themeToggleBtn.addEventListener('click', function () {
                    const activeTheme = document.documentElement.getAttribute('data-bs-theme');
                    applyTheme(activeTheme === 'dark' ? 'light' : 'dark');
                });
            }
        });
    </script>

    @yield('scripts')
</body>
</html>
