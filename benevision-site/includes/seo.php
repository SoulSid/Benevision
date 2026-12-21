<?php
/** Aides SEO : balises <head>, Open Graph, Twitter, JSON-LD. */

function seo_defaults(): array {
    return [
        'title'       => setting('site_name', SITE_NAME),
        'description' => setting('meta_description', SITE_TAGLINE),
        'canonical'   => abs_url(ltrim($_SERVER['REQUEST_URI'] ?? '', '/')),
        'og_image'    => setting('og_image') ? abs_url(setting('og_image')) : abs_url('assets/img/og-default.jpg'),
        'type'        => 'website',
        'robots'      => 'index, follow',
        'jsonld'      => [],
    ];
}

/** Rend l'ensemble des balises meta du <head>. */
function seo_head(array $seo): string {
    $seo = array_merge(seo_defaults(), $seo);
    $siteName = setting('site_name', SITE_NAME);
    $fullTitle = $seo['title'] === $siteName
        ? $siteName . ' — ' . setting('site_tagline', SITE_TAGLINE)
        : $seo['title'] . ' — ' . $siteName;

    $out  = '<title>' . e($fullTitle) . "</title>\n";
    $out .= '<meta name="description" content="' . e($seo['description']) . "\">\n";
    $out .= '<meta name="robots" content="' . e($seo['robots']) . "\">\n";
    $out .= '<link rel="canonical" href="' . e($seo['canonical']) . "\">\n";

    // Open Graph
    $out .= '<meta property="og:type" content="' . e($seo['type']) . "\">\n";
    $out .= '<meta property="og:site_name" content="' . e($siteName) . "\">\n";
    $out .= '<meta property="og:title" content="' . e($fullTitle) . "\">\n";
    $out .= '<meta property="og:description" content="' . e($seo['description']) . "\">\n";
    $out .= '<meta property="og:url" content="' . e($seo['canonical']) . "\">\n";
    $out .= '<meta property="og:image" content="' . e($seo['og_image']) . "\">\n";
    $out .= '<meta property="og:locale" content="fr_FR">' . "\n";

    // Twitter
    $out .= '<meta name="twitter:card" content="summary_large_image">' . "\n";
    $out .= '<meta name="twitter:title" content="' . e($fullTitle) . "\">\n";
    $out .= '<meta name="twitter:description" content="' . e($seo['description']) . "\">\n";
    $out .= '<meta name="twitter:image" content="' . e($seo['og_image']) . "\">\n";

    // JSON-LD
    $blocks = $seo['jsonld'];
    if (!empty($blocks)) {
        if (isset($blocks['@context'])) $blocks = [$blocks]; // un seul objet
        foreach ($blocks as $block) {
            $out .= '<script type="application/ld+json">'
                  . json_encode($block, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                  . "</script>\n";
        }
    }
    return $out;
}

/** JSON-LD de l'entreprise (à inclure sur toutes les pages). */
function jsonld_business(): array {
    $sameAs = array_values(array_filter([
        setting('social_instagram'),
        setting('social_tiktok'),
        setting('social_facebook'),
    ]));
    $data = [
        '@context' => 'https://schema.org',
        '@type'    => 'ProfessionalService',
        'name'     => setting('site_name', SITE_NAME),
        'description' => setting('meta_description', SITE_TAGLINE),
        'url'      => abs_url(),
        'image'    => setting('og_image') ? abs_url(setting('og_image')) : abs_url('assets/img/og-default.jpg'),
        'email'    => setting('contact_email'),
        'telephone'=> setting('contact_phone'),
        'address'  => [
            '@type' => 'PostalAddress',
            'addressLocality' => setting('address_city', 'Dakar'),
            'addressCountry'  => setting('address_country', 'SN'),
        ],
        'areaServed' => setting('address_city', 'Dakar'),
        'priceRange' => setting('price_range', '€€'),
    ];
    if ($sameAs) $data['sameAs'] = $sameAs;
    return $data;
}

/** JSON-LD fil d'Ariane. $items = [['name'=>, 'url'=>], ...] */
function jsonld_breadcrumb(array $items): array {
    $list = [];
    foreach ($items as $i => $it) {
        $list[] = [
            '@type'    => 'ListItem',
            'position' => $i + 1,
            'name'     => $it['name'],
            'item'     => $it['url'],
        ];
    }
    return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $list];
}
