<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDiagnosticRequest;
use App\Models\Diagnostic;
use App\Services\DiagnosticService;
use App\Services\NotificationService;
use App\Services\ReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Contrôleur DiagnosticController
 * 
 * Gère la vitrine multilingue SPESORA GROUP (Douala), le catalogue des prestations,
 * le diagnostic Flash et les actions associées.
 */
class DiagnosticController extends Controller
{
    public function __construct(
        protected DiagnosticService $diagnosticService,
        protected ReportService $reportService,
        protected NotificationService $notificationService
    ) {}

    /**
     * Page d'accueil : Vitrine officielle SPESORA GROUP & Lancement du Diagnostic Flash.
     */
    public function index(): View
    {
        $services = $this->getLocalizedServices();
        $methodology = $this->getLocalizedMethodology();
        $values = $this->getLocalizedValues();
        $references = $this->getLocalizedReferences();
        $markets = $this->getLocalizedMarkets();
        $pillars = config('spesora.pillars', []);
        $totalDiagnostics = Diagnostic::count();

        return view('diagnostic.index', compact(
            'services',
            'methodology',
            'values',
            'references',
            'markets',
            'pillars',
            'totalDiagnostics'
        ));
    }

    /**
     * Page dédiée au catalogue complet des offres et prestations.
     */
    public function services(): View
    {
        $services = $this->getLocalizedServices();
        $methodology = $this->getLocalizedMethodology();
        $references = $this->getLocalizedReferences();
        $markets = $this->getLocalizedMarkets();
        $targets = config('spesora.targets', []);

        return view('diagnostic.services', compact(
            'services',
            'methodology',
            'references',
            'markets',
            'targets'
        ));
    }

    /**
     * Formulaire d'évaluation en ligne.
     * Permet le pré-ciblage d'un objectif selon le CTA d'un service cliqué.
     */
    public function create(Request $request): View
    {
        $pillars = config('spesora.pillars', []);
        $targets = config('spesora.targets', []);
        $preselectedTarget = $request->query('target', '');

        return view('diagnostic.form', compact('pillars', 'targets', 'preselectedTarget'));
    }

    /**
     * Traitement de la soumission du diagnostic.
     */
    public function store(StoreDiagnosticRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $organizationData = [
            'name' => $validated['company_name'],
            'sector' => $validated['sector'],
            'size' => $validated['size'],
            'budget_range' => $validated['budget_range'] ?? 'modere',
            'contact_name' => $validated['contact_name'] ?? null,
            'contact_email' => $validated['contact_email'] ?? null,
            'contact_phone' => $validated['contact_phone'] ?? null,
        ];

        $targetObjectifs = $validated['target_objectifs'] ?? [];

        // Extraction des réponses aux questions des 4 piliers
        $answersKeys = [
            'crm_tool', 'erp_billing_tool', 'collab_suite', 'marketing_tools', 'tools_integration',
            'hardware_age', 'network_quality', 'mobility_remote_work', 'servers_infrastructure',
            'backup_policy', 'auth_security', 'endpoint_protection', 'maintenance_support', 'gdpr_compliance',
            'automation_level', 'team_training', 'process_documentation', 'cross_team_collaboration',
        ];

        $answers = [];
        foreach ($answersKeys as $key) {
            $answers[$key] = $validated[$key] ?? '';
        }

        // Création, calcul et persistance dans MySQL spedeck via le service métier
        $diagnostic = $this->diagnosticService->submitDiagnostic(
            organizationData: $organizationData,
            answers: $answers,
            targetObjectifs: $targetObjectifs
        );

        $successMsg = (app()->getLocale() === 'en')
            ? 'Your diagnostic was calculated and saved in the database successfully. A summary email has been dispatched.'
            : 'Votre diagnostic a été calculé et enregistré dans la base de données avec succès. Un email récapitulatif a été transmis.';

        $redirectRoute = (app()->getLocale() === 'en') ? 'en.diagnostic.report' : 'diagnostic.report';

        return redirect()->route($redirectRoute, ['diagnostic' => $diagnostic->uuid])
                         ->with('success', $successMsg);
    }

    /**
     * Action d'envoi / renvoi du rapport par email.
     */
    public function sendEmail(Request $request, string $uuid): RedirectResponse
    {
        $diagnostic = Diagnostic::where('uuid', $uuid)->firstOrFail();

        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $sent = $this->notificationService->resendReportEmail($diagnostic, $validated['email']);

        $isEn = (app()->getLocale() === 'en');

        if ($sent) {
            $msg = $isEn
                ? "The report has been successfully sent to {$validated['email']}."
                : "Le rapport a été envoyé avec succès à l'adresse {$validated['email']}.";
            return back()->with('success', $msg);
        }

        $errorMsg = $isEn
            ? "An error occurred while sending the email."
            : "Une erreur est survenue lors de l'envoi de l'email.";

        return back()->with('error', $errorMsg);
    }

    /**
     * Action pour solliciter un accompagnement auprès des consultants SPESORA GROUP.
     */
    public function requestConsulting(Request $request, string $uuid): RedirectResponse
    {
        $diagnostic = Diagnostic::where('uuid', $uuid)->firstOrFail();

        $validated = $request->validate([
            'contact_name' => ['required', 'string', 'max:255'],
            'contact_email' => ['required', 'email'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'service_interest' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $contactData = [
            'name' => $validated['contact_name'],
            'email' => $validated['contact_email'],
            'phone' => $validated['contact_phone'] ?? null,
            'service_interest' => $validated['service_interest'] ?? 'Diagnostic & Accompagnement Global',
            'message' => $validated['message'] ?? null,
        ];

        $sent = $this->notificationService->sendConsultingRequest($diagnostic, $contactData);

        $isEn = (app()->getLocale() === 'en');

        if ($sent) {
            $msg = $isEn
                ? 'Your request has been forwarded to SPESORA GROUP. A consultant will reach out within 24 hours.'
                : 'Votre demande a bien été transmise à SPESORA GROUP. Un consultant prendra contact avec vous dans les 24h.';
            return back()->with('success', $msg);
        }

        $errMsg = $isEn
            ? "An error occurred while transmitting your request."
            : "Une erreur est survenue lors de la transmission de votre demande.";

        return back()->with('error', $errMsg);
    }

    /**
     * Retourne les services localisés en fonction de la locale courante.
     */
    protected function getLocalizedServices(): array
    {
        $services = config('spesora.services', []);

        if (app()->getLocale() !== 'en') {
            return $services;
        }

        $enServices = [
            'audit_performance' => [
                'id' => 'audit_performance',
                'number' => '01',
                'title' => 'Performance audit',
                'tagline' => 'An assessment of your tools, teams, and management before investing.',
                'icon' => 'bi-speedometer2',
                'badge_color' => '#5c2d42',
                'color' => 'plum',
                'target_key' => 'productivity_automation',
                'description' => 'Comprehensive evaluation of your digital maturity, workflow mapping, team productivity analysis, and identification of operational bottlenecks.',
                'deliverables' => [
                    'Assessment of current software and hardware',
                    'Evaluation of real skills and usage',
                    'Decision-making matrix before investing',
                    'Prioritized roadmap & Quick Wins',
                ],
                'cta_label' => 'Launch Flash Audit',
            ],
            'integration_logiciels' => [
                'id' => 'integration_logiciels',
                'number' => '02',
                'title' => 'Software integration',
                'tagline' => 'Solutions selected and deployed according to your real needs.',
                'icon' => 'bi-grid-1x2',
                'badge_color' => '#2e7d32',
                'color' => 'success',
                'target_key' => 'client_management',
                'description' => 'Selection, tailored configuration, and interconnection of business software (CRM, invoicing, ERP, collaborative tools, cloud suites).',
                'deliverables' => [
                    'Analysis & Advice: Business needs assessment and guided choice',
                    'Deployment: Installation, setup, and full configuration',
                    'Integration: Seamless connection to existing infrastructure',
                    'Data & Go-Live: Migration and operational onboarding',
                ],
                'cta_label' => 'Assess software needs',
            ],
            'formation' => [
                'id' => 'formation',
                'number' => '03',
                'title' => 'Professional training',
                'tagline' => 'Empowered users who fully leverage their tools.',
                'icon' => 'bi-mortarboard',
                'badge_color' => '#5c2d42',
                'color' => 'plum',
                'target_key' => 'process_digitization',
                'description' => 'Field-based programs and custom training materials to ensure immediate and lasting knowledge transfer.',
                'deliverables' => [
                    'Software Training: Hands-on mastery of business apps',
                    'Digital Skills: Modern collaboration and management tools',
                    'Pedagogy & Change: Practical workshops and human support',
                    'Custom guides and post-training follow-up',
                ],
                'cta_label' => 'Assess team skills',
            ],
            'support_technique' => [
                'id' => 'support_technique',
                'number' => '04',
                'title' => 'Technical support',
                'tagline' => 'Long-term support after rollout.',
                'icon' => 'bi-headset',
                'badge_color' => '#2e7d32',
                'color' => 'success',
                'target_key' => 'cybersecurity',
                'description' => 'Ongoing assistance, preventive and corrective maintenance, secure access, and disciplined day-to-day incident management.',
                'deliverables' => [
                    'Incident Resolution: Fast diagnosis and effective fix',
                    'User Assistance: Continuous help on access and queries',
                    'Flexible Modes: Remote or on-site interventions',
                    'Tracking & Logging: Thorough documentation for continuous improvement',
                ],
                'cta_label' => 'Test support resilience',
            ],
        ];

        return $enServices;
    }

    /**
     * Retourne la méthodologie localisée.
     */
    protected function getLocalizedMethodology(): array
    {
        if (app()->getLocale() !== 'en') {
            return config('spesora.methodology_steps', []);
        }

        return [
            [
                'step' => '01',
                'title' => 'Understand',
                'description' => 'In-depth analysis of your organization’s specific needs, existing systems, and constraints.',
                'icon' => 'bi-search',
            ],
            [
                'step' => '02',
                'title' => 'Recommend',
                'description' => 'Impartial recommendation of tailored solutions, calibrated to your objectives and budget.',
                'icon' => 'bi-lightbulb',
            ],
            [
                'step' => '03',
                'title' => 'Deploy',
                'description' => 'Technical setup, secure data migration, and seamless integration with existing tools.',
                'icon' => 'bi-cpu',
            ],
            [
                'step' => '04',
                'title' => 'Transfer',
                'description' => 'Dynamic, human-centered training to ensure fast onboarding and full autonomy.',
                'icon' => 'bi-person-check',
            ],
            [
                'step' => '05',
                'title' => 'Support',
                'description' => 'Ongoing technical support, performance tracking, and continuous improvement of workflows.',
                'icon' => 'bi-shield-check',
            ],
        ];
    }

    /**
     * Retourne les valeurs ajoutées localisées.
     */
    protected function getLocalizedValues(): array
    {
        if (app()->getLocale() !== 'en') {
            return config('spesora.values', []);
        }

        return [
            ['title' => 'Excellence', 'description' => 'Rigorous services perfectly calibrated to real needs.', 'icon' => 'bi-award'],
            ['title' => 'Proximity', 'description' => 'Active listening to operational constraints with accessible, personalized support.', 'icon' => 'bi-geo-alt'],
            ['title' => 'Innovation', 'description' => 'Continuous adoption of high-performance technologies.', 'icon' => 'bi-lightning-charge'],
            ['title' => 'Knowledge Transfer', 'description' => 'Sharing knowledge to guarantee full client autonomy.', 'icon' => 'bi-people'],
            ['title' => 'Reliability & Durability', 'description' => 'Building solid partnerships founded on transparency and mutual trust.', 'icon' => 'bi-hand-thumbs-up'],
        ];
    }

    /**
     * Retourne les références localisées.
     */
    protected function getLocalizedReferences(): array
    {
        $refs = config('spesora.references', []);

        if (app()->getLocale() !== 'en') {
            return $refs;
        }

        $refs['tagline'] = 'Proven business track record';
        $refs['intro'] = 'Specific missions completed as external service provider for NUMIAS SARL and TITAN DYNAMICS LLC BROKERS.';
        $refs['promise'] = 'For you: targeted, mission-based interventions with zero overhead.';
        $refs['projects'] = [
            [
                'title' => 'Online advertising campaign management',
                'clients' => 'TITAN DYNAMICS · NUMIAS',
                'icon' => 'bi-megaphone',
            ],
            [
                'title' => 'Web application UI/UX design & development',
                'clients' => 'NUMIAS',
                'icon' => 'bi-window-fullscreen',
            ],
            [
                'title' => 'Digital strategy consulting',
                'clients' => 'TITAN DYNAMICS',
                'icon' => 'bi-chat-left-dots',
            ],
            [
                'title' => 'Software quality assurance & testing',
                'clients' => 'NUMIAS',
                'icon' => 'bi-check2-circle',
            ],
        ];

        return $refs;
    }

    /**
     * Retourne les marchés cibles localisés.
     */
    protected function getLocalizedMarkets(): array
    {
        if (app()->getLocale() !== 'en') {
            return config('spesora.target_markets', []);
        }

        return [
            ['title' => 'SMEs & Enterprises', 'description' => 'Accelerating growth and streamlining management through digital tools.', 'icon' => 'bi-building'],
            ['title' => 'Institutions', 'description' => 'Modernizing public services, securing processes and organizational structures.', 'icon' => 'bi-bank'],
            ['title' => 'Educational Institutions', 'description' => 'Training centers, universities, and academic organizations.', 'icon' => 'bi-mortarboard'],
            ['title' => 'Freelancers & Independent Pros', 'description' => 'Professionals seeking software mastery and daily efficiency.', 'icon' => 'bi-person-badge'],
        ];
    }
}
