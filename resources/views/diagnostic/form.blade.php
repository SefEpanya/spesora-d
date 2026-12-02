@extends('layouts.app')

@section('title', 'Questionnaire • SPESORA Diagnostic Flash')
@section('navbar_class', 'navbar-transparent')

@section('content')
<!-- Titan Page Header avec bkgrnd.png -->
<section class="module bg-dark-60 about-page-header bg-spesora-plum-bkgrnd no-print" data-background="{{ asset('assets/img/bkgrnd.png') }}" style="padding: 90px 0 45px;">
    <div class="container">
        <div class="row">
            <div class="col-sm-8 col-sm-offset-2 text-center">
                <h1 class="module-title font-alt" style="margin-bottom: 10px;">Questionnaire Diagnostic Flash</h1>
                <div class="module-subtitle font-serif" style="margin-bottom: 0;">
                    Évaluez en 3 minutes la maturité de vos outils, de votre matériel, de votre sécurité et de vos équipes.
                </div>
            </div>
        </div>
    </div>
</section>

<div class="main">
    <section class="module-small">
        <div class="container" style="max-width: 960px;">

            <!-- Breadcrumb -->
            <ol class="breadcrumb no-print">
                <li><a href="{{ localized_route('home') }}">{{ __('spesora.nav.home') }}</a></li>
                <li class="active">Questionnaire Diagnostic Flash</li>
            </ol>

            <!-- Presets Bar (1-Click Test Scenarios) -->
            <div class="spesora-card no-print" style="border-left: 4px solid var(--spesora-plum);">
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; margin-bottom: 12px;">
                    <strong class="font-alt" style="color: #2ae467;"><i class="fa fa-magic"></i> Scénarios types SPESORA (Pré-remplissage 1-clic) :</strong>
                    <span class="text-muted small">Sélectionnez un profil pour tester le calcul de score</span>
                </div>
                <div class="row">
                    <div class="col-md-4" style="margin-bottom: 8px;">
                        <button type="button" class="btn btn-default btn-block text-left" style="white-space: normal; padding: 10px;" onclick="loadPreset('ecommerce_tpe')">
                            <strong>TPE Commerce &amp; E-commerce</strong><br>
                            <small class="text-muted">Cible : Gestion client &amp; Community management</small>
                        </button>
                    </div>
                    <div class="col-md-4" style="margin-bottom: 8px;">
                        <button type="button" class="btn btn-default btn-block text-left" style="white-space: normal; padding: 10px;" onclick="loadPreset('services_pme')">
                            <strong>PME Services &amp; Conseil</strong><br>
                            <small class="text-muted">Cible : Cybersécurité &amp; Dématérialisation</small>
                        </button>
                    </div>
                    <div class="col-md-4" style="margin-bottom: 8px;">
                        <button type="button" class="btn btn-default btn-block text-left" style="white-space: normal; padding: 10px;" onclick="loadPreset('industrie_eti')">
                            <strong>ETI Industrie &amp; Production</strong><br>
                            <small class="text-muted">Cible : Automatisation &amp; Modernisation matériel</small>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Main Diagnostic Form -->
            <form action="{{ localized_route('diagnostic.store') }}" method="POST" id="diagnosticForm">
                @csrf

                <!-- Section 1 : Organisation -->
                <div class="spesora-card">
                    <h4 class="font-alt" style="margin-top: 0; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                        <span class="label label-primary" style="margin-right: 8px;">1</span> Identification de l'Organisation
                    </h4>
                    <p class="text-muted small mb-20">Renseignez le contexte général de l'entreprise</p>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="company_name">Nom de l'organisation *</label>
                            <input type="text" class="form-control" id="company_name" name="company_name" required value="Acme Solutions">
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="sector">Secteur d'activité *</label>
                            <select class="form-control" id="sector" name="sector" required>
                                <option value="services" selected>Services & Conseil</option>
                                <option value="commerce">Commerce & E-commerce</option>
                                <option value="industrie">Industrie & BTP</option>
                                <option value="sante">Santé & Médico-social</option>
                                <option value="hotellerie">Hôtellerie & Restauration</option>
                                <option value="tech">Tech & Digital</option>
                                <option value="autre">Autre secteur</option>
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="size">Taille de l'organisation *</label>
                            <select class="form-control" id="size" name="size" required>
                                <option value="tpe">TPE (1 à 9 salariés)</option>
                                <option value="pme" selected>PME (10 à 49 salariés)</option>
                                <option value="eti">ETI (50 à 249 salariés)</option>
                                <option value="grande">Grande entreprise (250+)</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="contact_name">Interlocuteur référent</label>
                            <input type="text" class="form-control" id="contact_name" name="contact_name" placeholder="Nom et Prénom">
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="contact_email">Email de contact</label>
                            <input type="email" class="form-control" id="contact_email" name="contact_email" placeholder="contact@organisation.com">
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="budget_range">Capacité budgétaire d'amélioration</label>
                            <select class="form-control" id="budget_range" name="budget_range">
                                <option value="limite">Budget contraint / Économique</option>
                                <option value="modere" selected>Budget modéré / Équilibré</option>
                                <option value="confortable">Budget actif / Investissement prioritaire</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Section 2 : Objectifs Stratégiques -->
                <div class="spesora-card" style="border-top: 3px solid var(--spesora-plum);">
                    <h4 class="font-alt" style="margin-top: 0; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                        <span class="label label-primary" style="margin-right: 8px;">2</span> Objectifs Stratégiques Ciblés (La "Fiche de Poste" du SI)
                    </h4>
                    <p class="text-muted small mb-20">Sélectionnez les priorités que l'existant doit soutenir pour le calcul d'adéquation</p>

                    <div class="row">
                        @foreach($targets as $key => $target)
                        <div class="col-md-6">
                            <div class="checkbox" style="background: #f9f9f9; border: 1px solid #e5e5e5; padding: 12px 15px 12px 35px; border-radius: 3px; margin-bottom: 12px;">
                                <label style="font-weight: 600;">
                                    <input class="target-cb" type="checkbox" name="target_objectifs[]" value="{{ $key }}" id="target_{{ $key }}"
                                        @if(!empty($preselectedTarget) ? ($key === $preselectedTarget) : in_array($key, ['client_management', 'cybersecurity'])) checked @endif>
                                    {{ $target['label'] }}
                                </label>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Section 3 : Pilier Logiciel -->
                <div class="spesora-card">
                    <h4 class="font-alt" style="margin-top: 0; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                        <span class="label label-primary" style="margin-right: 8px;">3</span> Pilier 1 : Logiciel &amp; Applications
                    </h4>
                    <p class="text-muted small mb-20">Outils de gestion commerciale, facturation et collaboration</p>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="crm_tool">Gestion commerciale &amp; CRM</label>
                            <select class="form-control" id="crm_tool" name="crm_tool">
                                <option value="aucun">Aucun outil formalisé</option>
                                <option value="tableur_excel" selected>Tableur Excel / Feuilles volantes</option>
                                <option value="crm_basique">CRM simple (HubSpot free, Pipedrive, Notion...)</option>
                                <option value="crm_avance">CRM structuré et interconnecté (Salesforce, HubSpot Pro...)</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="erp_billing_tool">Facturation, Devis &amp; ERP</label>
                            <select class="form-control" id="erp_billing_tool" name="erp_billing_tool">
                                <option value="aucun_facture_papier">Factures papier / Word artisanal</option>
                                <option value="tableur">Tableur Excel manuel</option>
                                <option value="logiciel_facturation_simple" selected>Logiciel SaaS simple (Pennylane, Axonaut, Tiime)</option>
                                <option value="erp_integre">ERP complet intégré (Odoo, Sage, SAP, Cegid)</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="collab_suite">Messagerie &amp; Suite collaborative</label>
                            <select class="form-control" id="collab_suite" name="collab_suite">
                                <option value="email_perso_fournisseur">Emails personnels ou hébergeur basique webmail</option>
                                <option value="email_pro_standard">Email pro avec nom de domaine sans suite cloud</option>
                                <option value="suite_cloud_m365_google" selected>Suite Cloud unifiée (Microsoft 365 ou Google Workspace)</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="marketing_tools">Outils Marketing &amp; Community Management</label>
                            <select class="form-control" id="marketing_tools" name="marketing_tools">
                                <option value="aucun">Aucune présence ni outil</option>
                                <option value="reseaux_sociaux_manuel" selected>Publications manuelles directes sur réseaux sociaux</option>
                                <option value="outils_marketing_dedies_mailchimp_buffer">Outils dédiés (Buffer, Metricool, Canva Pro, Brevo)</option>
                            </select>
                        </div>
                        <div class="col-md-12 form-group">
                            <label for="tools_integration">Intégration &amp; interconnexion des logiciels</label>
                            <select class="form-control" id="tools_integration" name="tools_integration">
                                <option value="silos_aucun_lien">Logiciels isolés en silos : ressaisie manuelle totale</option>
                                <option value="imports_exports_manuels" selected>Exports / Imports manuels par fichiers CSV/Excel</option>
                                <option value="integration_api_zapier">Connecteurs automatisés (Make, Zapier, APIs directes)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Section 4 : Pilier Matériel -->
                <div class="spesora-card">
                    <h4 class="font-alt" style="margin-top: 0; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                        <span class="label label-info" style="margin-right: 8px;">4</span> Pilier 2 : Matériel &amp; Réseau
                    </h4>
                    <p class="text-muted small mb-20">Ordinateurs, connectivité internet et travail nomade</p>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="hardware_age">Âge moyen du parc informatique</label>
                            <select class="form-control" id="hardware_age" name="hardware_age">
                                <option value="plus_de_5_ans">Plus de 5 ans (lenteurs, pannes régulières)</option>
                                <option value="entre_3_et_5_ans" selected>Entre 3 et 5 ans (fonctionnel mais hétérogène)</option>
                                <option value="moins_de_3_ans">Moins de 3 ans (récent, rapide, SSD généralisé)</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="network_quality">Qualité du Réseau &amp; Wi-Fi</label>
                            <select class="form-control" id="network_quality" name="network_quality">
                                <option value="adsl_4g_instable">ADSL ou 4G instable / Déconnexions</option>
                                <option value="fibre_grand_public_wifi_box" selected>Fibre grand public avec Wi-Fi standard box</option>
                                <option value="fibre_pro_wifi_mesh_switchs">Fibre Pro (GTR) + Wi-Fi maillé professionnel</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="mobility_remote_work">Équipements Nomades &amp; Télétravail</label>
                            <select class="form-control" id="mobility_remote_work" name="mobility_remote_work">
                                <option value="fixes_uniquement_pas_de_vpn">PC fixes uniquement / Pas d'accès distant sécurisé</option>
                                <option value="portables_heterogenes_vpn_basique" selected>PC portables hétérogènes / VPN basique ou BYOD</option>
                                <option value="portables_securises_vpn_mdm">Portables sécurisés (chiffrement BitLocker + MDM)</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="servers_infrastructure">Hébergement &amp; Serveurs</label>
                            <select class="form-control" id="servers_infrastructure" name="servers_infrastructure">
                                <option value="serveur_local_obsolete">Serveur local ancien non supervisé</option>
                                <option value="serveur_local_recent">Serveur local récent sous contrat</option>
                                <option value="cloud_ou_hybride_maitrise" selected>100% Cloud ou Hybride moderne maîtrisé</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Section 5 : Pilier Opérationnel & Sécurité -->
                <div class="spesora-card">
                    <h4 class="font-alt" style="margin-top: 0; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                        <span class="label label-danger" style="margin-right: 8px;">5</span> Pilier 3 : Opérationnel &amp; Sécurité
                    </h4>
                    <p class="text-muted small mb-20">Sauvegardes 3-2-1, résilience cyber, RGPD et maintenance</p>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="backup_policy">Politique de sauvegarde des données</label>
                            <select class="form-control" id="backup_policy" name="backup_policy">
                                <option value="aucune">Aucune sauvegarde systématique</option>
                                <option value="cle_usb_disque_externe_irregulier">Disque externe / Clé USB manuel</option>
                                <option value="sauvegarde_cloud_automatique_sans_test" selected>Sauvegarde Cloud auto sans test de restauration</option>
                                <option value="regle_321_automatisee_testee">Règle 3-2-1 immuable et restaurations testées</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="auth_security">Authentification &amp; Mots de passe</label>
                            <select class="form-control" id="auth_security" name="auth_security">
                                <option value="mot_de_passe_simple_partage">Mots de passe simples partagés, pas de 2FA</option>
                                <option value="mot_de_passe_unique_par_agent" selected>Mots de passe individuels mais sans 2FA généralisé</option>
                                <option value="mfa_gestionnaire_mdp_deploie">MFA (Double facteur) obligatoire + Coffre-fort MdP</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="endpoint_protection">Protection des Postes &amp; Antivirus</label>
                            <select class="form-control" id="endpoint_protection" name="endpoint_protection">
                                <option value="antivirus_gratuit_ou_aucun">Antivirus gratuit grand public ou absent</option>
                                <option value="antivirus_standard_incomplet" selected>Antivirus standard sans console centralisée</option>
                                <option value="edr_antivirus_centralise_maj_auto">Protection EDR managée avec mises à jour auto</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="maintenance_support">Maintenance &amp; Support informatique</label>
                            <select class="form-control" id="maintenance_support" name="maintenance_support">
                                <option value="au_coup_par_coup_ami_bricoleur">Au coup par coup / Bricolage improvisé</option>
                                <option value="referent_interne_non_dedie" selected>Référent interne non informaticien qui dépanne</option>
                                <option value="infogerance_contrat_sla_ou_dsi">Contrat d'infogérance avec SLA garanti ou DSI</option>
                            </select>
                        </div>
                        <div class="col-md-12 form-group">
                            <label for="gdpr_compliance">Sensibilisation &amp; Conformité RGPD</label>
                            <select class="form-control" id="gdpr_compliance" name="gdpr_compliance">
                                <option value="aucune_notion">Aucune démarche ni sensibilisation</option>
                                <option value="sensibilisation_partielle" selected>Démarche partielle / Notion basique</option>
                                <option value="conformite_documentee_dpo_registre">Registre tenu, DPO désigné et conformité suivie</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Section 6 : Pilier Productivité -->
                <div class="spesora-card">
                    <h4 class="font-alt" style="margin-top: 0; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                        <span class="label label-success" style="margin-right: 8px;">6</span> Pilier 4 : Productivité &amp; Humain
                    </h4>
                    <p class="text-muted small mb-20">Automatisation des tâches, culture numérique et documentation</p>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="automation_level">Automatisation des tâches répétitives</label>
                            <select class="form-control" id="automation_level" name="automation_level">
                                <option value="100_pourcent_manuel">100% manuel : ressaisie permanente</option>
                                <option value="quelques_macros_ou_zapier_isole" selected>Quelques automatisations isolées (macros ou Zapier basique)</option>
                                <option value="workflows_automatises_standardises">Workflows standardisés connectant les outils</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="team_training">Formation numérique des équipes</label>
                            <select class="form-control" id="team_training" name="team_training">
                                <option value="jamais_formes_autodidactes">Aucune formation : autodidactes hétérogènes</option>
                                <option value="formation_sur_le_tas_ponctuelle" selected>Formation sur le tas informelle lors des arrivées</option>
                                <option value="plan_formation_continu_outils_digitaux">Plan de formation continu et sensibilisation cyber</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="process_documentation">Documentation des procédures (SOP / Wiki)</label>
                            <select class="form-control" id="process_documentation" name="process_documentation">
                                <option value="tout_est_dans_la_tete">Tout est oral : risque élevé lors des départs</option>
                                <option value="quelques_fiches_non_a_jour" selected>Quelques documents Word/PDF épars souvent obsolètes</option>
                                <option value="wikis_procedures_claires_documentees">Base de connaissances collaborative à jour (Notion, SharePoint)</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="cross_team_collaboration">Fluidité de la collaboration inter-équipes</label>
                            <select class="form-control" id="cross_team_collaboration" name="cross_team_collaboration">
                                <option value="friction_chacun_son_fichier">Frictions : fichiers verrouillés, versions concurrentes</option>
                                <option value="echanges_emails_lourds" selected>Flux lourds par emails avec pièces jointes multiples</option>
                                <option value="travail_collaboratif_temps_reel_chat">Édition simultanée en temps réel &amp; messagerie d'équipe</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="row" style="margin-top: 20px;">
                    <div class="col-sm-6 text-muted small" style="padding-top: 10px;">
                        <i class="fa fa-shield text-success"></i> Données sécurisées &amp; traitées conformément au protocole SPESORA GROUP.
                    </div>
                    <div class="col-sm-6 text-right">
                        <button type="submit" class="btn btn-spesora-green btn-round btn-lg">
                            <i class="fa fa-calculator"></i> Calculer le Diagnostic &amp; les Recommandations
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
    const presets = {
        ecommerce_tpe: {
            company_name: 'NovaStyle Boutique',
            sector: 'commerce',
            size: 'tpe',
            budget_range: 'modere',
            targets: ['client_management', 'digital_presence'],
            answers: {
                crm_tool: 'tableur_excel',
                erp_billing_tool: 'logiciel_facturation_simple',
                collab_suite: 'suite_cloud_m365_google',
                marketing_tools: 'reseaux_sociaux_manuel',
                tools_integration: 'imports_exports_manuels',
                hardware_age: 'entre_3_et_5_ans',
                network_quality: 'fibre_grand_public_wifi_box',
                mobility_remote_work: 'portables_heterogenes_vpn_basique',
                servers_infrastructure: 'cloud_ou_hybride_maitrise',
                backup_policy: 'sauvegarde_cloud_automatique_sans_test',
                auth_security: 'mot_de_passe_simple_partage',
                endpoint_protection: 'antivirus_standard_incomplet',
                maintenance_support: 'referent_interne_non_dedie',
                gdpr_compliance: 'sensibilisation_partielle',
                automation_level: 'quelques_macros_ou_zapier_isole',
                team_training: 'formation_sur_le_tas_ponctuelle',
                process_documentation: 'quelques_fiches_non_a_jour',
                cross_team_collaboration: 'echanges_emails_lourds'
            }
        },
        services_pme: {
            company_name: 'Stratégie & Conseil Partenaires',
            sector: 'services',
            size: 'pme',
            budget_range: 'confortable',
            targets: ['cybersecurity', 'process_digitization'],
            answers: {
                crm_tool: 'crm_basique',
                erp_billing_tool: 'tableur',
                collab_suite: 'suite_cloud_m365_google',
                marketing_tools: 'outils_marketing_dedies_mailchimp_buffer',
                tools_integration: 'imports_exports_manuels',
                hardware_age: 'entre_3_et_5_ans',
                network_quality: 'fibre_grand_public_wifi_box',
                mobility_remote_work: 'portables_heterogenes_vpn_basique',
                servers_infrastructure: 'cloud_ou_hybride_maitrise',
                backup_policy: 'cle_usb_disque_externe_irregulier',
                auth_security: 'mot_de_passe_simple_partage',
                endpoint_protection: 'antivirus_standard_incomplet',
                maintenance_support: 'au_coup_par_coup_ami_bricoleur',
                gdpr_compliance: 'sensibilisation_partielle',
                automation_level: 'quelques_macros_ou_zapier_isole',
                team_training: 'jamais_formes_autodidactes',
                process_documentation: 'tout_est_dans_la_tete',
                cross_team_collaboration: 'echanges_emails_lourds'
            }
        },
        industrie_eti: {
            company_name: 'MécanoTech Industries',
            sector: 'industrie',
            size: 'eti',
            budget_range: 'modere',
            targets: ['productivity_automation', 'hardware_modernization'],
            answers: {
                crm_tool: 'aucun',
                erp_billing_tool: 'erp_integre',
                collab_suite: 'email_pro_standard',
                marketing_tools: 'aucun',
                tools_integration: 'silos_aucun_lien',
                hardware_age: 'plus_de_5_ans',
                network_quality: 'adsl_4g_instable',
                mobility_remote_work: 'fixes_uniquement_pas_de_vpn',
                servers_infrastructure: 'serveur_local_obsolete',
                backup_policy: 'sauvegarde_cloud_automatique_sans_test',
                auth_security: 'mot_de_passe_unique_par_agent',
                endpoint_protection: 'antivirus_gratuit_ou_aucun',
                maintenance_support: 'referent_interne_non_dedie',
                gdpr_compliance: 'aucune_notion',
                automation_level: '100_pourcent_manuel',
                team_training: 'jamais_formes_autodidactes',
                process_documentation: 'quelques_fiches_non_a_jour',
                cross_team_collaboration: 'friction_chacun_son_fichier'
            }
        }
    };

    function loadPreset(key) {
        const p = presets[key];
        if (!p) return;

        document.getElementById('company_name').value = p.company_name;
        document.getElementById('sector').value = p.sector;
        document.getElementById('size').value = p.size;
        document.getElementById('budget_range').value = p.budget_range;

        // Targets
        document.querySelectorAll('.target-cb').forEach(cb => {
            cb.checked = p.targets.includes(cb.value);
        });

        // Answers
        for (const [id, val] of Object.entries(p.answers)) {
            const el = document.getElementById(id);
            if (el) el.value = val;
        }

        const input = document.getElementById('company_name');
        input.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
</script>
@endsection
