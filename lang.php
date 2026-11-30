<?php

$allowedLangs = ['fr', 'en'];

// Changement de langue → cookie + redirection vers une URL propre (sans ?lang=)
if (isset($_GET['lang']) && in_array($_GET['lang'], $allowedLangs, true)) {
    $chosen = $_GET['lang'];
    setcookie('jadi_lang', $chosen, [
        'expires' => time() + 60 * 60 * 24 * 365,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    $_COOKIE['jadi_lang'] = $chosen;

    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if (!is_string($path) || $path === '') {
        $path = '/';
    }

    header('Location: ' . $path, true, 303);
    exit;
}

// En l’absence de cookie uniquement → français par défaut
$lang = (
    isset($_COOKIE['jadi_lang']) && in_array($_COOKIE['jadi_lang'], $allowedLangs, true)
) ? $_COOKIE['jadi_lang'] : 'fr';

$translations = [
    'fr' => [
        'meta_title' => 'JADI DIGITAL — Studio digital AI-native à Casablanca',
        'meta_description' => 'JADI DIGITAL, le studio qui a conçu Talents du Maroc : MVP, plateformes en marque blanche, automatisations et agents IA, maintenance applicative et accessibilité pour les entreprises européennes.',
        'eyebrow' => 'Studio digital',
        'hero_badge' => 'AI NATIVE',
        'title' => 'On code ce que vous ressentez.',
        'subtitle' => 'Nous concevons et déployons des solutions digitales sur mesure, propulsées par l\'intelligence artificielle, avec des cycles de livraison ultra-rapides — au service des startups, PME et grands groupes.',
        'cta_primary' => 'Discutons de votre projet',
        'cta_secondary' => 'Voir nos offres',
        'founder_eyebrow' => 'Le fondateur',
        'founder_name' => 'Khalid Jadi',
        'founder_role' => 'Fondateur de JADI DIGITAL',
        'founder_photo_alt' => 'Khalid Jadi, fondateur de JADI DIGITAL',
        'founder_summary' => [
            'Diplômé de l\'École Mohammadia d\'Ingénieurs (EMI) en génie industriel, Khalid Jadi conjugue plus de 10 ans d\'expérience en management opérationnel et stratégique avec une solide expertise en intelligence artificielle et en développement logiciel.',
            'Depuis plus de 5 ans, il accompagne les entreprises dans la conception et la mise en production de solutions digitales à forte valeur ajoutée : agents IA métiers, automatisation de l\'accès aux connaissances internes, plateformes web, applications mobiles et logiciels sur mesure. Son approche garantit des systèmes fiables, performants et directement pilotés par le retour sur investissement (ROI).',
        ],
        'founder_stats' => [
            ['value' => '5+ ans', 'label' => 'd\'ingénierie logicielle et de pratiques AI'],
            ['value' => '10+ ans', 'label' => 'de management opérationnel et stratégique'],
            ['value' => 'EMI', 'label' => 'Ingénieur, génie industriel'],
        ],
        'founder_skills_title' => 'Expertises',
        'founder_skills' => [
            'Direction & Stratégie d\'entreprise',
            'Pilotage de projets & ROI',
            'Développement Full-Stack',
            'Ingénierie IA & Automatisation',
        ],
        'offers_eyebrow' => 'Nos offres',
        'offers_title' => 'Trois axes d\'activité',
        'offer_services_label' => 'Services',
        'offers' => [
            [
                'title' => 'Talents du Maroc',
                'subtitle' => 'https://talentsdumaroc.com',
                'url' => 'https://talentsdumaroc.com',
                'desc' => 'Propriétaire et gérant de la plateforme qui connecte les talents marocains aux entreprises nationales et internationales.',
                'services' => [
                    'Pool de talents',
                    'Mise en relation',
                    'Abonnements',
                    'Sourcing',
                    'Recrutement',
                    'Annonces',
                ],
            ],
            [
                'title' => 'Agence digitale & systèmes d\'IA métier',
                'subtitle' => 'AI-native',
                'desc' => 'Nous concevons et déployons des applications web, mobiles, logiciels de bureau et agents IA sur mesure pour automatiser vos processus, fiabiliser vos données et assister vos équipes.',
                'services' => [
                    'Agents IA autonomes',
                    'Gestion documentaire intelligente',
                    'Applications web sur mesure',
                    'Applications mobiles',
                    'Logiciels poste de travail (Desktop)',
                ],
            ],
            [
                'title' => 'Conseil & Implantation Maroc',
                'subtitle' => 'Votre antenne au Maroc, de A à Z',
                'desc' => 'Conseil stratégique et accompagnement opérationnel de bout en bout pour ouvrir votre filiale, bureau de représentation ou centre de production.',
                'services' => [
                    'Études de faisabilité',
                    'Business plan',
                    'Création juridique',
                    'Formalités administratives',
                    'Choix du local',
                    'Recrutement',
                    'Gestion',
                ],
            ],
        ],
        'contact_title' => 'Discutons de votre projet',
        'contact_desc' => 'Réponse sous 24 h. Le premier échange est gratuit.',
        'form' => [
            'name' => 'Nom complet',
            'email' => 'E-mail',
            'company' => 'Entreprise (optionnel)',
            'message' => 'Message',
            'submit' => 'Envoyer le message',
            'sending' => 'Envoi en cours…',
            'sent' => 'Message envoyé. Nous vous répondons sous 24 h.',
            'error' => 'L\'envoi a échoué. Veuillez réessayer.',
            'name_required' => 'Indiquez votre nom.',
            'email_required' => 'Indiquez votre e-mail.',
            'email_invalid' => 'Indiquez une adresse e-mail valide.',
            'message_required' => 'Rédigez votre message.',
            'message_min' => 'Le message doit contenir au moins 20 caractères.',
        ],
        'footer' => [
            'tagline' => 'Studio digital AI-native.',
            'email' => 'contact@jadi-digital.com',
            'phone_fr' => '+33 7 56 92 72 00',
            'phone_ma' => '+212 6 22 10 90 76',
            'address_fr' => 'Paris, France',
            'address_ma' => 'Casablanca, Maroc',
            'label_france' => 'France',
            'label_maroc' => 'Maroc',
            'social_linkedin' => 'LinkedIn',
            'social_linkedin_url' => 'https://www.linkedin.com/company/jadi-digital/',
            'copyright' => '© 2026 JADI DIGITAL. Tous droits réservés.',
        ],
    ],
    'en' => [
        'meta_title' => 'JADI DIGITAL — AI-native digital studio in Casablanca',
        'meta_description' => 'JADI DIGITAL, the studio behind Talents du Maroc: MVPs, white-label platforms, AI automations and agents, application maintenance and accessibility for European companies.',
        'eyebrow' => 'Digital studio',
        'hero_badge' => 'AI NATIVE',
        'title' => 'We code what you feel.',
        'subtitle' => 'We design and deploy custom digital solutions powered by artificial intelligence, with ultra-fast delivery cycles — for startups, SMEs and large organisations.',
        'cta_primary' => 'Let\'s talk about your project',
        'cta_secondary' => 'See our services',
        'founder_eyebrow' => 'The founder',
        'founder_name' => 'Khalid Jadi',
        'founder_role' => 'Founder of JADI DIGITAL',
        'founder_photo_alt' => 'Khalid Jadi, founder of JADI DIGITAL',
        'founder_summary' => [
            'A graduate of the Mohammadia School of Engineers (EMI) in industrial engineering, Khalid Jadi combines 10+ years of operational and strategic management with strong expertise in artificial intelligence and software development.',
            'For more than 5 years, he has helped companies design and ship high-value digital solutions: business AI agents, automated access to internal knowledge, web platforms, mobile apps and custom software. His approach delivers reliable, high-performance systems driven by return on investment (ROI).',
        ],
        'founder_stats' => [
            ['value' => '5+ yrs', 'label' => 'of software engineering and AI practices'],
            ['value' => '10+ yrs', 'label' => 'of operational and strategic management'],
            ['value' => 'EMI', 'label' => 'Industrial engineering degree'],
        ],
        'founder_skills_title' => 'Expertise',
        'founder_skills' => [
            'Business leadership & strategy',
            'Project management & ROI',
            'Full-stack development',
            'AI engineering & automation',
        ],
        'offers_eyebrow' => 'Our services',
        'offers_title' => 'Three lines of business',
        'offer_services_label' => 'Services',
        'offers' => [
            [
                'title' => 'Talents du Maroc',
                'subtitle' => 'https://talentsdumaroc.com',
                'url' => 'https://talentsdumaroc.com',
                'desc' => 'Owner and operator of the platform that connects Moroccan talent with national and international companies.',
                'services' => [
                    'Talent pool',
                    'Matchmaking',
                    'Subscriptions',
                    'Sourcing',
                    'Recruitment',
                    'Job postings',
                ],
            ],
            [
                'title' => 'Digital agency & business AI systems',
                'subtitle' => 'AI-native',
                'desc' => 'We design and deploy custom web apps, mobile apps, desktop software and AI agents to automate your processes, strengthen your data reliability and support your teams.',
                'services' => [
                    'Autonomous AI agents',
                    'Intelligent document management',
                    'Custom web applications',
                    'Mobile applications',
                    'Desktop workstation software',
                ],
            ],
            [
                'title' => 'Consulting & Morocco setup',
                'subtitle' => 'Your Morocco base, from A to Z',
                'desc' => 'Strategic advisory and end-to-end operational support to open your subsidiary, representation office or production centre.',
                'services' => [
                    'Feasibility studies',
                    'Business plan',
                    'Company incorporation',
                    'Administrative formalities',
                    'Site selection',
                    'Recruitment',
                    'Management',
                ],
            ],
        ],
        'contact_title' => 'Let\'s talk about your project',
        'contact_desc' => 'Reply within 24 hours. The first conversation is free.',
        'form' => [
            'name' => 'Full name',
            'email' => 'Email',
            'company' => 'Company (optional)',
            'message' => 'Message',
            'submit' => 'Send message',
            'sending' => 'Sending…',
            'sent' => 'Message sent. We will reply within 24 hours.',
            'error' => 'Sending failed. Please try again.',
            'name_required' => 'Please enter your name.',
            'email_required' => 'Please enter your email.',
            'email_invalid' => 'Please enter a valid email address.',
            'message_required' => 'Please write your message.',
            'message_min' => 'Message must be at least 20 characters.',
        ],
        'footer' => [
            'tagline' => 'AI-native digital studio.',
            'email' => 'contact@jadi-digital.com',
            'phone_fr' => '+33 7 56 92 72 00',
            'phone_ma' => '+212 6 22 10 90 76',
            'address_fr' => 'Paris, France',
            'address_ma' => 'Casablanca, Morocco',
            'label_france' => 'France',
            'label_maroc' => 'Morocco',
            'social_linkedin' => 'LinkedIn',
            'social_linkedin_url' => 'https://www.linkedin.com/company/jadi-digital/',
            'copyright' => '© 2026 JADI DIGITAL. All rights reserved.',
        ],
    ],
];

function __(string $key, mixed $default = null): mixed
{
    global $lang, $translations;

    $parts = explode('.', $key);
    $value = $translations[$lang] ?? [];

    foreach ($parts as $part) {
        if (! is_array($value) || ! array_key_exists($part, $value)) {
            return $default ?? $key;
        }
        $value = $value[$part];
    }

    return $value;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function lang_url(string $newLang): string
{
    // Lien de bascule uniquement ; la page revient ensuite sur / (sans query)
    return '?lang=' . rawurlencode($newLang);
}

function asset_url(string $path): string
{
    $file = __DIR__ . '/' . ltrim($path, './');
    $version = is_file($file) ? (string) filemtime($file) : (string) time();

    return './' . ltrim($path, './') . '?v=' . rawurlencode($version);
}
