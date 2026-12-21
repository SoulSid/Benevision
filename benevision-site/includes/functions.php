<?php
/** Fonctions utilitaires partagées (public + admin). */

/* ------------------------------------------------------------------ */
/*  Échappement & sortie                                              */
/* ------------------------------------------------------------------ */

/** Échappe pour affichage HTML. */
function e($v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Échappe pour un attribut d'URL. */
function eurl($v): string {
    return rawurlencode((string)$v);
}

/* ------------------------------------------------------------------ */
/*  URLs & assets                                                      */
/* ------------------------------------------------------------------ */

/** Construit une URL absolue-au-site à partir d'un chemin. */
function url(string $path = ''): string {
    $base = rtrim(BASE_PATH, '/');
    if ($path === '' || $path === '/') return $base === '' ? '/' : $base . '/';
    return $base . '/' . ltrim($path, '/');
}

/** URL d'un asset (css/js/img/uploads). */
function asset(string $path): string {
    return url($path);
}

/** URL absolue complète (schéma + hôte) — pour SEO/OpenGraph/sitemap. */
function abs_url(string $path = ''): string {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return $scheme . '://' . $host . url($path);
}

/** Redirection interne. */
function redirect(string $path): void {
    header('Location: ' . url($path));
    exit;
}

/* ------------------------------------------------------------------ */
/*  Slugs                                                              */
/* ------------------------------------------------------------------ */

function slugify(string $text): string {
    $text = trim($text);
    if (function_exists('iconv')) {
        $t = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
        if ($t !== false) $text = $t;
    }
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim($text, '-');
    return $text !== '' ? $text : 'element';
}

/** Slug unique dans une table (colonne slug). */
function unique_slug(string $base, string $table, ?int $ignoreId = null): string {
    $slug = slugify($base);
    $candidate = $slug;
    $i = 2;
    while (true) {
        $sql = "SELECT COUNT(*) FROM {$table} WHERE slug = ?";
        $params = [$candidate];
        if ($ignoreId) { $sql .= " AND id <> ?"; $params[] = $ignoreId; }
        if ((int)qv($sql, $params) === 0) return $candidate;
        $candidate = $slug . '-' . $i++;
    }
}

/* ------------------------------------------------------------------ */
/*  Réglages (table settings)                                          */
/* ------------------------------------------------------------------ */

function setting(string $key, $default = '') {
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        foreach (qa("SELECT skey, svalue FROM settings") as $row) {
            $cache[$row['skey']] = $row['svalue'];
        }
    }
    return array_key_exists($key, $cache) ? $cache[$key] : $default;
}

function set_setting(string $key, $value): void {
    q("INSERT INTO settings (skey, svalue) VALUES (?, ?)
       ON DUPLICATE KEY UPDATE svalue = VALUES(svalue)", [$key, $value]);
}

/* ------------------------------------------------------------------ */
/*  CSRF                                                               */
/* ------------------------------------------------------------------ */

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string {
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void {
    $ok = isset($_POST['_csrf']) && hash_equals($_SESSION['csrf'] ?? '', $_POST['_csrf']);
    if (!$ok) {
        http_response_code(400);
        exit('Requête invalide (jeton CSRF). Rechargez la page et réessayez.');
    }
}

/* ------------------------------------------------------------------ */
/*  Messages flash                                                     */
/* ------------------------------------------------------------------ */

function flash(string $msg, string $type = 'success'): void {
    $_SESSION['flash'][] = ['msg' => $msg, 'type' => $type];
}

function flash_take(): array {
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

/* ------------------------------------------------------------------ */
/*  Divers                                                             */
/* ------------------------------------------------------------------ */

function is_active(string $route, string $current): string {
    return $route === $current ? ' aria-current="page"' : '';
}

/** Rend une vue publique dans le layout. $view = nom de fichier sans extension. */
function render(string $view, array $data = []): void {
    extract($data, EXTR_SKIP);
    $__view = $view;
    require __DIR__ . '/../views/layout.php';
}

/** Affiche le ruban horizontal (échangeur). $mod = classe additionnelle. */
function hband(string $mod = ''): void {
    $hbandMod = $mod;
    include __DIR__ . '/../views/partials/hband.php';
}
