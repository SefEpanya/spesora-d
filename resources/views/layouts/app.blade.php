<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="h-100" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $isEn = app()->getLocale() === 'en';
        $seoTitle = trim($__env->yieldContent('title')) ?: __('spesora.brand.name') . ' • ' . __('spesora.brand.full_title');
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
            'email' => config('spesora.support_email', 'contact@spesora.group'),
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

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --spesora-plum: #582a3d;
            --spesora-plum-dark: #3a1625;
            --spesora-plum-light: #733951;
            --spesora-green: #2e7d32;
            --spesora-green-bright: #16a34a;
            --spesora-green-light: #e8f5e9;
            --spesora-cream: #faf7f2;
            --spesora-card-bg: #ffffff;
            --spesora-border: #e8e0d51a;
            --spesora-text: #1e191c;
            --spesora-nav-bg: rgba(255, 255, 255, 0.94);
            --spesora-subbar-bg: #2a0f1a;
            --spesora-bg-img: url('{{ asset('assets/img/bkgrnd.png') }}');
        }

        [data-bs-theme="dark"] {
            --spesora-plum: #9a486b;
            --spesora-plum-dark: #1a0d13;
            --spesora-plum-light: #b85d84;
            --spesora-green: #4ade80;
            --spesora-green-bright: #22c55e;
            --spesora-green-light: rgba(74, 222, 128, 0.14);
            --spesora-cream: #100e13;
            --spesora-card-bg: #1a1620;
            --spesora-border: #332939;
            --spesora-text: #f3eff5;
            --spesora-nav-bg: rgba(22, 18, 28, 0.94);
            --spesora-subbar-bg: #0c0910;
        }

        body {
            background-color: var(--spesora-cream);
            background-image: linear-gradient(rgba(250, 247, 242, 0.94), rgba(250, 247, 242, 0.94)), var(--spesora-bg-img);
            background-repeat: repeat;
            background-size: auto, 420px;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: var(--spesora-text);
            line-height: 1.6;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        [data-bs-theme="dark"] body {
            background-image: linear-gradient(rgba(16, 14, 19, 0.90), rgba(16, 14, 19, 0.92)), var(--spesora-bg-img);
        }

        /* Arrière-plan principal avec bkgrnd.png pour les sections majeures */
        .bg-spesora-pattern {
            background-image: linear-gradient(135deg, rgba(58, 22, 37, 0.88) 0%, rgba(88, 42, 61, 0.84) 55%, rgba(28, 12, 19, 0.92) 100%), var(--spesora-bg-img);
            background-repeat: repeat;
            background-size: cover, 420px;
            background-position: center;
        }

        .bg-spesora-pattern-dark {
            background-image: linear-gradient(135deg, rgba(20, 12, 18, 0.88) 0%, rgba(58, 22, 37, 0.85) 100%), var(--spesora-bg-img);
            background-repeat: repeat;
            background-size: cover, 380px;
            background-position: center;
        }

        .bg-spesora-pattern-light {
            background-color: var(--spesora-card-bg);
            background-image: linear-gradient(rgba(255, 255, 255, 0.93), rgba(255, 255, 255, 0.95)), var(--spesora-bg-img);
            background-repeat: repeat;
            background-size: cover, 360px;
        }

        [data-bs-theme="dark"] .bg-spesora-pattern-light {
            background-image: linear-gradient(rgba(26, 22, 32, 0.90), rgba(26, 22, 32, 0.93)), var(--spesora-bg-img);
        }

        .navbar-spesora {
            background-color: var(--spesora-nav-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--spesora-border);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }

        .brand-logo-img {
            height: auto;
            width: 150px;
            border-radius: 10px;
            object-fit: cover;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        .text-spesora-plum { color: var(--spesora-plum) !important; }
        .text-spesora-green { color: var(--spesora-green) !important; }

        .btn-spesora {
            background: linear-gradient(135deg, var(--spesora-plum) 0%, var(--spesora-plum-dark) 100%);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #ffffff !important;
            font-weight: 600;
            padding: 0.55rem 1.35rem;
            border-radius: 50px;
            box-shadow: 0 4px 14px rgba(88, 42, 61, 0.28);
            transition: all 0.2s ease;
        }
        .btn-spesora:hover {
            opacity: 0.95;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(88, 42, 61, 0.38);
        }

        .btn-spesora-green {
            background: linear-gradient(135deg, #2e7d32 0%, #1b5e20 100%);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #ffffff !important;
            font-weight: 600;
            padding: 0.55rem 1.35rem;
            border-radius: 50px;
            box-shadow: 0 4px 14px rgba(46, 125, 50, 0.3);
            transition: all 0.2s ease;
        }
        .btn-spesora-green:hover {
            opacity: 0.95;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(46, 125, 50, 0.4);
        }

        .btn-spesora-outline {
            border: 2px solid var(--spesora-plum);
            color: var(--spesora-plum) !important;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.2s ease;
        }
        .btn-spesora-outline:hover {
            background-color: var(--spesora-plum);
            color: #ffffff !important;
        }

        .card-custom {
            border: 1px solid var(--spesora-border);
            border-radius: 1.25rem;
            background-color: var(--spesora-card-bg);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.04);
            transition: transform 0.22s ease, box-shadow 0.22s ease, background-color 0.25s ease, border-color 0.25s ease;
        }

        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 28px rgba(0, 0, 0, 0.10);
        }

        .pill-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.35rem 0.95rem;
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.02em;
        }

        .pill-plum {
            background-color: rgba(88, 42, 61, 0.12);
            color: var(--spesora-plum);
            border: 1px solid rgba(88, 42, 61, 0.25);
        }

        .pill-green {
            background-color: var(--spesora-green-light);
            color: var(--spesora-green);
            border: 1px solid rgba(46, 125, 50, 0.3);
        }

        .lang-switch-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.35rem 0.75rem;
            border-radius: 50px;
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s ease;
            border: 1px solid var(--spesora-border);
        }
        .lang-switch-btn:hover {
            transform: translateY(-1px);
        }

        .theme-toggle-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--spesora-border);
            background-color: transparent;
            color: var(--spesora-text);
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .theme-toggle-btn:hover {
            background-color: rgba(88, 42, 61, 0.1);
            transform: rotate(15deg);
        }

        .nav-link {
            font-weight: 500;
            transition: color 0.15s ease;
        }
        .nav-link:hover {
            color: var(--spesora-plum) !important;
        }

        [data-bs-theme="dark"] .bg-white {
            background-color: #1a1620 !important;
        }
        [data-bs-theme="dark"] .bg-light {
            background-color: #231e2b !important;
        }
        [data-bs-theme="dark"] .text-dark {
            color: #f3eff5 !important;
        }
        [data-bs-theme="dark"] .text-muted {
            color: #a99eb0 !important;
        }
        [data-bs-theme="dark"] .border {
            border-color: #332939 !important;
        }
        [data-bs-theme="dark"] .table {
            --bs-table-bg: #1a1620;
            --bs-table-color: #f3eff5;
            --bs-table-border-color: #332939;
        }
        [data-bs-theme="dark"] .form-control,
        [data-bs-theme="dark"] .form-select {
            background-color: #15121a;
            border-color: #3d3243;
            color: #f3eff5;
        }
        [data-bs-theme="dark"] .form-control:focus,
        [data-bs-theme="dark"] .form-select:focus {
            background-color: #1a1620;
            border-color: var(--spesora-plum);
            color: #f3eff5;
        }

        @media print {
            .no-print { display: none !important; }
            body { background-color: #ffffff !important; background-image: none !important; }
            .card-custom { box-shadow: none !important; border: 1px solid #cbd5e1 !important; }
        }
    </style>
    @yield('styles')
</head>
<body class="d-flex flex-column h-100">

    <!-- Top Sub-Bar -->
    <div class="py-1 px-3 small no-print" style="background-color: var(--spesora-subbar-bg); font-size: 0.8rem; border-bottom: 1px solid rgba(255,255,255,0.08);">
        <div class="container d-flex justify-content-between align-items-center text-white">
            <div class="d-flex align-items-center gap-3">
                <span><i class="bi bi-geo-alt-fill text-warning me-1"></i> {{ __('spesora.brand.name') }} · <strong>{{ __('spesora.brand.sublocation') }}</strong></span>
                <span class="d-none d-md-inline text-white-50">|</span>
                <span class="d-none d-md-inline text-white-50">{{ __('spesora.brand.tagline') }}</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="d-none d-sm-inline"><i class="bi bi-envelope me-1 text-warning"></i> {{ config('spesora.support_email', 'contact@spesora.group') }}</span>
                <a href="{{ localized_route('admin.dashboard') }}" class="text-white text-decoration-none opacity-75 hover-opacity-100">
                    <i class="bi bi-shield-lock me-1"></i> {{ __('spesora.nav.consultant_area') }}
                </a>
            </div>
        </div>
    </div>

    <!-- Navigation Header -->
    <header class="navbar navbar-expand-lg navbar-spesora sticky-top no-print">
        <div class="container py-2">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ localized_route('home') }}">
                <img src="{{ asset('assets/img/spsr.png') }}" alt="{{ __('spesora.brand.name') }}" class="brand-logo-img">
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link {{ (request()->routeIs('home') || request()->routeIs('en.home')) ? 'active fw-bold text-spesora-plum' : '' }}" href="{{ localized_route('home') }}">
                            {{ __('spesora.nav.home') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ localized_route('home') }}#services">
                            {{ __('spesora.nav.pillars') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ localized_route('home') }}#methode">
                            {{ __('spesora.nav.method') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ localized_route('home') }}#references">
                            {{ __('spesora.nav.references') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ (request()->routeIs('services') || request()->routeIs('en.services')) ? 'active fw-bold text-spesora-plum' : '' }}" href="{{ localized_route('services') }}">
                            {{ __('spesora.nav.services') }}
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <!-- Language Switcher (FR to EN with /en URL) -->
                    @if(app()->getLocale() === 'en')
                        <a href="{{ switch_locale_url('fr') }}" class="lang-switch-btn bg-light text-dark shadow-sm" title="Passer en Français">
                            <i class="bi bi-globe2 text-spesora-plum"></i>
                            <span class="badge bg-secondary-subtle text-secondary me-1">EN</span>
                            <span class="text-primary fw-bold">FR &rarr;</span>
                        </a>
                    @else
                        <a href="{{ switch_locale_url('en') }}" class="lang-switch-btn bg-light text-dark shadow-sm" title="Switch to English (/en)">
                            <i class="bi bi-globe2 text-spesora-plum"></i>
                            <span class="badge bg-secondary-subtle text-secondary me-1">FR</span>
                            <span class="text-primary fw-bold">EN (/en) &rarr;</span>
                        </a>
                    @endif

                    <!-- Dark Mode Toggle Icon -->
                    <button type="button" class="theme-toggle-btn shadow-sm" id="themeToggleBtn" title="{{ __('spesora.nav.theme_toggle') }}" aria-label="{{ __('spesora.nav.theme_toggle') }}">
                        <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
                    </button>

                    <!-- CTA Diagnostic Button -->
                    <a href="{{ localized_route('diagnostic.create') }}" class="btn btn-spesora btn-sm">
                        <i class="bi bi-speedometer2 me-1"></i> {{ __('spesora.nav.launch_diagnostic') }}
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-shrink-0 my-3">
        <div class="container mb-3 no-print">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm d-flex align-items-center" role="alert" style="background-color: var(--spesora-green-light);">
                    <i class="bi bi-check-circle-fill fs-5 me-2 text-success"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm d-flex align-items-center" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5 me-2 text-danger"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm" role="alert">
                    <div class="fw-bold mb-1"><i class="bi bi-x-circle me-1"></i> Veuillez corriger les erreurs ci-dessous :</div>
                    <ul class="mb-0 small ps-3">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif
        </div>

        @yield('content')
    </main>

    <!-- Footer Officiel SPESORA GROUP avec bkgrnd.png et logo spsr.png -->
    <footer class="footer mt-auto text-white pt-5 pb-4 no-print bg-spesora-pattern-dark" style="border-top:0.2px solid #555;">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img src="{{ asset('assets/img/spsr.png') }}" alt="{{ __('spesora.brand.name') }}" class="brand-logo-img">
                    </div>
                    <p class="text-white-50 small mb-3">
                        {{ __('spesora.footer.desc') }}
                    </p>
                </div>

                <div class="col-lg-2 col-6">
                    <h6 class="text-uppercase fw-bold text-warning mb-3" style="font-size: 0.8rem; letter-spacing: 0.05em;">{{ __('spesora.footer.what_we_bring') }}</h6>
                    <ul class="list-unstyled small text-white-50">
                        <li class="mb-2"><a href="{{ localized_route('home') }}#services" class="text-white-50 text-decoration-none hover-white">{{ __('spesora.pillars_section.p1_title') }}</a></li>
                        <li class="mb-2"><a href="{{ localized_route('home') }}#services" class="text-white-50 text-decoration-none hover-white">{{ __('spesora.pillars_section.p2_title') }}</a></li>
                        <li class="mb-2"><a href="{{ localized_route('home') }}#services" class="text-white-50 text-decoration-none hover-white">{{ __('spesora.pillars_section.p3_title') }}</a></li>
                        <li class="mb-2"><a href="{{ localized_route('home') }}#services" class="text-white-50 text-decoration-none hover-white">{{ __('spesora.pillars_section.p4_title') }}</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-6">
                    <h6 class="text-uppercase fw-bold text-warning mb-3" style="font-size: 0.8rem; letter-spacing: 0.05em;">{{ __('spesora.footer.clients_title') }}</h6>
                    <ul class="list-unstyled small text-white-50">
                        <li class="mb-2"><strong>NUMIAS SARL</strong></li>
                        <li class="mb-2"><strong>TITAN DYNAMICS LLC BROKERS</strong></li>
                        <li class="mb-2 text-white-50 pt-1" style="font-size: 0.75rem;">
                            <em>{{ __('spesora.footer.clients_quote') }}</em>
                        </li>
                    </ul>
                </div>

                <div class="col-lg-3">
                    <h6 class="text-uppercase fw-bold text-warning mb-3" style="font-size: 0.8rem; letter-spacing: 0.05em;">{{ __('spesora.footer.diagnostic_box_title') }}</h6>
                    <p class="text-white-50 small mb-3">
                        {{ __('spesora.footer.diagnostic_box_desc') }}
                    </p>
                    <a href="{{ localized_route('diagnostic.create') }}" class="btn btn-spesora-green btn-sm w-100 rounded-pill">
                        <i class="bi bi-play-circle me-1"></i> {{ __('spesora.footer.diagnostic_box_cta') }}
                    </a>
                </div>
            </div>

            <div class="border-top border-white border-opacity-10 pt-3 text-center text-white-50 small">
                <span>&copy; {{ date('Y') }} <strong>{{ __('spesora.brand.name') }} · {{ __('spesora.brand.sublocation') }}</strong>. {{ __('spesora.footer.rights') }}</span>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Dark Mode & UI Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const themeToggleBtn = document.getElementById('themeToggleBtn');
            const themeIcon = document.getElementById('themeIcon');

            function applyTheme(theme) {
                document.documentElement.setAttribute('data-bs-theme', theme);
                localStorage.setItem('spesora_theme', theme);

                if (theme === 'dark') {
                    themeIcon.className = 'bi bi-sun-fill text-warning';
                } else {
                    themeIcon.className = 'bi bi-moon-stars-fill text-dark';
                }
            }

            const currentTheme = document.documentElement.getAttribute('data-bs-theme') || 'light';
            applyTheme(currentTheme);

            if (themeToggleBtn) {
                themeToggleBtn.addEventListener('click', function () {
                    const activeTheme = document.documentElement.getAttribute('data-bs-theme');
                    const nextTheme = activeTheme === 'dark' ? 'light' : 'dark';
                    applyTheme(nextTheme);
                });
            }
        });
    </script>

    @yield('scripts')
</body>
</html>
