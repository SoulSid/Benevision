<?php
/** Connexion PDO partagée. */

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            if (defined('APP_ENV') && APP_ENV === 'dev') {
                http_response_code(500);
                exit('Erreur de connexion à la base : ' . htmlspecialchars($e->getMessage()));
            }
            http_response_code(500);
            exit('Le site est momentanément indisponible (base de données). Vérifiez includes/config.php.');
        }
    }
    return $pdo;
}

/** Raccourci : exécute une requête préparée et renvoie le statement. */
function q(string $sql, array $params = []): PDOStatement {
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st;
}

/** Première ligne. */
function q1(string $sql, array $params = []) {
    return q($sql, $params)->fetch();
}

/** Toutes les lignes. */
function qa(string $sql, array $params = []): array {
    return q($sql, $params)->fetchAll();
}

/** Valeur scalaire de la première colonne. */
function qv(string $sql, array $params = []) {
    return q($sql, $params)->fetchColumn();
}
