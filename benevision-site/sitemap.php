<?php
/** Plan du site XML dynamique (accessible via /sitemap.xml grâce au routeur). */
if (!defined('WEBROOT')) { require __DIR__ . '/includes/bootstrap.php'; }
require_once __DIR__ . '/includes/queries.php';

header('Content-Type: application/xml; charset=utf-8');

$urls = [
    ['loc' => abs_url(),            'freq' => 'weekly',  'pri' => '1.0'],
    ['loc' => abs_url('portfolio'), 'freq' => 'weekly',  'pri' => '0.9'],
    ['loc' => abs_url('tarifs'),    'freq' => 'monthly', 'pri' => '0.7'],
    ['loc' => abs_url('studio'),    'freq' => 'monthly', 'pri' => '0.6'],
    ['loc' => abs_url('contact'),   'freq' => 'yearly',  'pri' => '0.5'],
];
foreach (get_all_galleries() as $g) {
    $urls[] = [
        'loc'     => abs_url('galerie/' . $g['slug']),
        'freq'    => 'monthly',
        'pri'     => '0.8',
        'lastmod' => !empty($g['created_at']) ? date('Y-m-d', strtotime($g['created_at'])) : null,
    ];
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo "  <url>\n";
    echo '    <loc>' . e($u['loc']) . "</loc>\n";
    if (!empty($u['lastmod'])) echo '    <lastmod>' . e($u['lastmod']) . "</lastmod>\n";
    echo '    <changefreq>' . $u['freq'] . "</changefreq>\n";
    echo '    <priority>' . $u['pri'] . "</priority>\n";
    echo "  </url>\n";
}
echo '</urlset>' . "\n";
