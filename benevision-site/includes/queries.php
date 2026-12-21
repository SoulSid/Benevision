<?php
/** Requêtes métier réutilisées par les pages publiques. */

function get_categories(): array {
    return qa("SELECT * FROM categories ORDER BY sort_order, name");
}

/** Catégories réellement utilisées par au moins une galerie publiée avec photos. */
function get_active_categories(): array {
    return qa("SELECT DISTINCT c.*
               FROM categories c
               JOIN galleries g ON g.category_id = c.id AND g.published = 1
               JOIN photos p ON p.gallery_id = g.id
               ORDER BY c.sort_order, c.name");
}

/** Toutes les photos publiées (avec catégorie + galerie) pour le portfolio. */
function get_portfolio_photos(): array {
    return qa("SELECT p.*, g.title AS gallery_title, g.slug AS gallery_slug,
                      c.name AS category_name, c.slug AS category_slug
               FROM photos p
               JOIN galleries g ON g.id = p.gallery_id AND g.published = 1
               LEFT JOIN categories c ON c.id = g.category_id
               ORDER BY g.sort_order, g.created_at DESC, p.sort_order, p.id");
}

function get_featured_galleries(int $limit = 3): array {
    $limit = max(1, (int)$limit);
    return qa("SELECT g.*, c.name AS category_name,
                      (SELECT file_thumb FROM photos WHERE gallery_id = g.id
                        ORDER BY (id = g.cover_photo_id) DESC, sort_order, id LIMIT 1) AS cover_thumb,
                      (SELECT COUNT(*) FROM photos WHERE gallery_id = g.id) AS photo_count
               FROM galleries g
               LEFT JOIN categories c ON c.id = g.category_id
               WHERE g.published = 1 AND g.featured = 1
               ORDER BY g.sort_order, g.created_at DESC
               LIMIT $limit");
}

function get_all_galleries(): array {
    return qa("SELECT g.*, c.name AS category_name,
                      (SELECT file_thumb FROM photos WHERE gallery_id = g.id
                        ORDER BY (id = g.cover_photo_id) DESC, sort_order, id LIMIT 1) AS cover_thumb,
                      (SELECT COUNT(*) FROM photos WHERE gallery_id = g.id) AS photo_count
               FROM galleries g
               LEFT JOIN categories c ON c.id = g.category_id
               WHERE g.published = 1
               ORDER BY g.sort_order, g.created_at DESC");
}

function get_gallery_by_slug(string $slug): ?array {
    $g = q1("SELECT g.*, c.name AS category_name, c.slug AS category_slug
             FROM galleries g LEFT JOIN categories c ON c.id = g.category_id
             WHERE g.slug = ? AND g.published = 1", [$slug]);
    return $g ?: null;
}

function get_gallery_photos(int $galleryId): array {
    return qa("SELECT * FROM photos WHERE gallery_id = ? ORDER BY sort_order, id", [$galleryId]);
}

function get_pricing(): array {
    return qa("SELECT * FROM pricing_packages WHERE published = 1 ORDER BY sort_order, id");
}
