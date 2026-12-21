<?php
/** Traitement d'images à l'upload (GD) : génère une vignette + un grand format. */

const IMG_THUMB_W = 850;
const IMG_FULL_W  = 1600;
const IMG_THUMB_Q = 80;
const IMG_FULL_Q  = 85;

/**
 * Traite un fichier téléversé.
 * @return array{thumb:string, full:string, width:int, height:int} chemins relatifs au webroot
 * @throws RuntimeException
 */
function process_upload(array $file, string $uploadDir): array {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException(upload_error_message($file['error'] ?? UPLOAD_ERR_NO_FILE));
    }
    if (!is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('Fichier invalide.');
    }

    $info = @getimagesize($file['tmp_name']);
    if ($info === false) {
        throw new RuntimeException('Le fichier n\'est pas une image valide.');
    }
    [$srcW, $srcH] = $info;
    $mime = $info['mime'];

    $src = load_image($file['tmp_name'], $mime);
    if (!$src) {
        throw new RuntimeException('Format d\'image non pris en charge (JPEG, PNG ou WebP attendu).');
    }
    $src = fix_orientation($src, $file['tmp_name'], $mime);
    $srcW = imagesx($src);
    $srcH = imagesy($src);

    if (!is_dir($uploadDir)) {
        @mkdir($uploadDir, 0755, true);
    }
    $base = date('Y/m') . '/' . bin2hex(random_bytes(8));
    $dir  = $uploadDir . '/' . dirname($base);
    if (!is_dir($dir)) @mkdir($dir, 0755, true);

    $thumbRel = 'uploads/' . $base . '_t.jpg';
    $fullRel  = 'uploads/' . $base . '_f.jpg';
    $thumbAbs = $uploadDir . '/' . $base . '_t.jpg';
    $fullAbs  = $uploadDir . '/' . $base . '_f.jpg';

    $fullImg  = resize_to_width($src, $srcW, $srcH, IMG_FULL_W);
    imagejpeg($fullImg, $fullAbs, IMG_FULL_Q);
    $fullW = imagesx($fullImg);
    $fullH = imagesy($fullImg);
    imagedestroy($fullImg);

    $thumbImg = resize_to_width($src, $srcW, $srcH, IMG_THUMB_W);
    imagejpeg($thumbImg, $thumbAbs, IMG_THUMB_Q);
    imagedestroy($thumbImg);

    imagedestroy($src);

    return ['thumb' => $thumbRel, 'full' => $fullRel, 'width' => $fullW, 'height' => $fullH];
}

function load_image(string $path, string $mime) {
    switch ($mime) {
        case 'image/jpeg': return @imagecreatefromjpeg($path);
        case 'image/png':  return @imagecreatefrompng($path);
        case 'image/webp': return function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false;
        default:           return false;
    }
}

function fix_orientation($img, string $path, string $mime) {
    if ($mime !== 'image/jpeg' || !function_exists('exif_read_data')) return $img;
    $exif = @exif_read_data($path);
    if (!$exif || empty($exif['Orientation'])) return $img;
    switch ((int)$exif['Orientation']) {
        case 3: return imagerotate($img, 180, 0);
        case 6: return imagerotate($img, -90, 0);
        case 8: return imagerotate($img, 90, 0);
    }
    return $img;
}

function resize_to_width($src, int $srcW, int $srcH, int $targetW) {
    if ($srcW <= $targetW) {
        $dstW = $srcW; $dstH = $srcH;
    } else {
        $dstW = $targetW;
        $dstH = (int)round($srcH * $targetW / $srcW);
    }
    $dst = imagecreatetruecolor($dstW, $dstH);
    // Fond blanc pour aplatir la transparence PNG/WebP vers JPEG.
    $white = imagecolorallocate($dst, 255, 255, 255);
    imagefilledrectangle($dst, 0, 0, $dstW, $dstH, $white);
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $dstW, $dstH, $srcW, $srcH);
    return $dst;
}

function upload_error_message(int $code): string {
    switch ($code) {
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE: return 'Le fichier dépasse la taille maximale autorisée.';
        case UPLOAD_ERR_PARTIAL:   return 'Le fichier n\'a été que partiellement téléversé.';
        case UPLOAD_ERR_NO_FILE:   return 'Aucun fichier envoyé.';
        default:                   return 'Erreur lors du téléversement (code ' . $code . ').';
    }
}

/** Supprime les fichiers physiques d'une photo. */
function delete_photo_files(array $photo, string $webroot): void {
    foreach (['file_thumb', 'file_full'] as $k) {
        if (!empty($photo[$k])) {
            $p = $webroot . '/' . ltrim($photo[$k], '/');
            if (is_file($p)) @unlink($p);
        }
    }
}
