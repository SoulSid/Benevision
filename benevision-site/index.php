<?php
/** Contrôleur frontal — routage des pages publiques. */
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/seo.php';
require __DIR__ . '/includes/queries.php';

// Détermine la route à partir de l'URI, en retirant BASE_PATH.
$uri  = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
$base = rtrim(BASE_PATH, '/');
if ($base !== '' && strpos($uri, $base) === 0) {
    $uri = substr($uri, strlen($base));
}
$route = trim(rawurldecode($uri), '/');

// Sitemap & robots gérés dynamiquement
if ($route === 'sitemap.xml') { require __DIR__ . '/sitemap.php'; exit; }

switch (true) {

    case $route === '':
        route_home();
        break;

    case $route === 'portfolio':
        route_portfolio();
        break;

    case preg_match('#^galerie/([a-z0-9\-]+)$#', $route, $m) === 1:
        route_gallery($m[1]);
        break;

    case $route === 'tarifs':
        route_tarifs();
        break;

    case $route === 'studio':
        route_studio();
        break;

    case $route === 'contact':
        route_contact();
        break;

    case $route === 'mentions-legales':
        route_legal();
        break;

    default:
        route_404();
}

/* ------------------------------------------------------------------ */

function route_home(): void {
    $featured = get_featured_galleries(3);
    $categories = get_active_categories();
    $allPhotos = get_portfolio_photos();
    $recent = array_slice($allPhotos, 0, 6);
    $heroSlides = array_slice($allPhotos, 0, 12);
    render('home', [
        'seo' => [
            'title'       => setting('site_name', SITE_NAME),
            'description' => setting('meta_description', SITE_TAGLINE),
            'canonical'   => abs_url(),
            'jsonld'      => [jsonld_business()],
        ],
        'featured'   => $featured,
        'categories' => $categories,
        'recent'     => $recent,
        'heroSlides' => $heroSlides,
        'route'      => 'home',
    ]);
}

function route_portfolio(): void {
    $photos = get_portfolio_photos();
    $categories = get_active_categories();
    render('portfolio', [
        'seo' => [
            'title'       => 'Portfolio',
            'description' => 'Sélection de mariages, portraits, événements et campagnes photographiés par '
                             . setting('site_name', SITE_NAME) . ' à Dakar et ailleurs.',
            'canonical'   => abs_url('portfolio'),
            'jsonld'      => [jsonld_breadcrumb([
                ['name' => 'Accueil', 'url' => abs_url()],
                ['name' => 'Portfolio', 'url' => abs_url('portfolio')],
            ])],
        ],
        'photos'     => $photos,
        'categories' => $categories,
        'route'      => 'portfolio',
    ]);
}

function route_gallery(string $slug): void {
    $g = get_gallery_by_slug($slug);
    if (!$g) { route_404(); return; }
    $photos = get_gallery_photos((int)$g['id']);
    $cover = $photos[0]['file_full'] ?? null;

    $imageList = [];
    foreach ($photos as $p) {
        $imageList[] = abs_url($p['file_full']);
    }
    $galleryJsonLd = [
        '@context' => 'https://schema.org',
        '@type'    => 'ImageGallery',
        'name'     => $g['title'],
        'description' => $g['description'] ?: $g['subtitle'],
        'url'      => abs_url('galerie/' . $g['slug']),
        'image'    => $imageList,
    ];

    render('gallery', [
        'seo' => [
            'title'       => $g['seo_title'] ?: $g['title'],
            'description' => $g['seo_description'] ?: ($g['description'] ?: $g['subtitle'] ?: ('Galerie ' . $g['title'])),
            'canonical'   => abs_url('galerie/' . $g['slug']),
            'type'        => 'article',
            'og_image'    => $cover ? abs_url($cover) : null,
            'jsonld'      => [
                $galleryJsonLd,
                jsonld_breadcrumb([
                    ['name' => 'Accueil', 'url' => abs_url()],
                    ['name' => 'Portfolio', 'url' => abs_url('portfolio')],
                    ['name' => $g['title'], 'url' => abs_url('galerie/' . $g['slug'])],
                ]),
            ],
        ],
        'gallery' => $g,
        'photos'  => $photos,
        'route'   => 'portfolio',
    ]);
}

function route_tarifs(): void {
    $packages = get_pricing();
    render('tarifs', [
        'seo' => [
            'title'       => 'Tarifs',
            'description' => 'Nos formules photo : mariage, portrait, événementiel, publicité. '
                             . 'Devis personnalisé sous 48 h.',
            'canonical'   => abs_url('tarifs'),
            'jsonld'      => [jsonld_breadcrumb([
                ['name' => 'Accueil', 'url' => abs_url()],
                ['name' => 'Tarifs', 'url' => abs_url('tarifs')],
            ])],
        ],
        'packages' => $packages,
        'route'    => 'tarifs',
    ]);
}

function route_studio(): void {
    render('studio', [
        'seo' => [
            'title'       => 'Le studio',
            'description' => setting('studio_intro', 'Découvrez le studio ' . setting('site_name', SITE_NAME)
                             . ', notre approche et notre équipe.'),
            'canonical'   => abs_url('studio'),
            'jsonld'      => [jsonld_business()],
        ],
        'route' => 'studio',
    ]);
}

function route_contact(): void {
    $errors = [];
    $sent = false;
    $old = ['name' => '', 'email' => '', 'phone' => '', 'event_type' => '', 'event_date' => '', 'location' => '', 'message' => ''];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrf_check();
        foreach ($old as $k => $_) { $old[$k] = trim($_POST[$k] ?? ''); }
        // Honeypot anti-spam
        if (!empty($_POST['website'])) { $sent = true; }
        else {
            if ($old['name'] === '')  $errors['name'] = 'Votre nom est requis.';
            if ($old['email'] === '' || !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Adresse e-mail invalide.';
            if ($old['message'] === '') $errors['message'] = 'Merci d\'écrire quelques mots sur votre projet.';
            if (!$errors) {
                q("INSERT INTO messages (name, email, phone, event_type, event_date, location, message, ip)
                   VALUES (?,?,?,?,?,?,?,?)", [
                    $old['name'], $old['email'], $old['phone'], $old['event_type'],
                    $old['event_date'], $old['location'], $old['message'],
                    substr($_SERVER['REMOTE_ADDR'] ?? '', 0, 64),
                ]);
                $sent = true;
                $old = array_map(fn() => '', $old);
            }
        }
    }

    render('contact', [
        'seo' => [
            'title'       => 'Contact',
            'description' => 'Parlons de votre projet photo. Réponse et proposition sous 48 h. '
                             . setting('address_city', 'Dakar') . ', ' . setting('address_country_name', 'Sénégal') . '.',
            'canonical'   => abs_url('contact'),
            'jsonld'      => [jsonld_business()],
        ],
        'errors' => $errors,
        'sent'   => $sent,
        'old'    => $old,
        'route'  => 'contact',
    ]);
}

function route_legal(): void {
    render('legal', [
        'seo' => [
            'title'       => 'Mentions légales',
            'description' => 'Mentions légales du site ' . setting('site_name', SITE_NAME) . '.',
            'canonical'   => abs_url('mentions-legales'),
            'robots'      => 'noindex, follow',
        ],
        'route' => '',
    ]);
}

function route_404(): void {
    http_response_code(404);
    render('404', [
        'seo' => [
            'title'  => 'Page introuvable',
            'robots' => 'noindex, follow',
        ],
        'route' => '',
    ]);
}
