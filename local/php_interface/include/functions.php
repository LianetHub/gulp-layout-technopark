<?php

/**
 * Конвертирует изображение в формат WebP.
 *
 * @param string $srcPath   Абсолютный путь к исходному файлу
 * @param int    $quality   Качество WebP от 0 до 100
 * @param bool   $saveToFile  true — сохранить рядом с оригиналом, false — вернуть бинарные данные
 * @return string|false     Путь к WebP-файлу, бинарные данные или false при ошибке
 */
function convertToWebp(string $srcPath, int $quality = 90, bool $saveToFile = true)
{
    if (!file_exists($srcPath)) {
        return false;
    }
    $mime = mime_content_type($srcPath);
    // Уже WebP — возвращаем относительный путь
    if ($mime === 'image/webp') {
        return str_replace($_SERVER['DOCUMENT_ROOT'], '', $srcPath);
    }
    $webpAbsPath = preg_replace('/\.[^.]+$/', '.webp', $srcPath);
    // Файл уже сконвертирован — возвращаем существующий
    if (file_exists($webpAbsPath)) {
        return str_replace($_SERVER['DOCUMENT_ROOT'], '', $webpAbsPath);
    }
    switch ($mime) {
        case 'image/jpeg':
            $image = imagecreatefromjpeg($srcPath);
            break;
        case 'image/png':
            $image = imagecreatefrompng($srcPath);
            imagepalettetotruecolor($image);
            imagealphablending($image, true);
            imagesavealpha($image, true);
            break;
        case 'image/gif':
            $image = imagecreatefromgif($srcPath);
            break;
        default:
            return false;
    }
    if (!$image) {
        return false;
    }
    if (!$saveToFile) {
        ob_start();
        imagewebp($image, null, $quality);
        $data = ob_get_clean();
        imagedestroy($image);
        return $data;
    }
    $result = imagewebp($image, $webpAbsPath, $quality);
    imagedestroy($image);
    if (!$result) {
        return false;
    }
    return str_replace($_SERVER['DOCUMENT_ROOT'], '', $webpAbsPath);
}

/**
 * Возращает только цифры из строки
 *
 */
function filter_var_custom($string, $flag = false) {
    // Убираем всё, кроме цифр и знака +
    $filtered = preg_replace('/[^0-9\+]/', '', $string);

    // Если знак + не в самом начале строки, удаляем его
    if (substr($filtered, 0, 1) !== '+') {
        $filtered = preg_replace('/\+/', '', $filtered);
    }

    return $filtered;
}

/**
 * Версия локального ассета по времени изменения файла.
 *
 * @param string $path Путь от корня сайта, например /css/style.min.css
 * @return int
 */
function asset_ver($path)
{
    $full = $_SERVER['DOCUMENT_ROOT'] . $path;
    return is_file($full) ? filemtime($full) : time();
}

/**
 * Серверный ключ SmartCaptcha из локального secrets.php.
 *
 * @return string
 */
function get_smartcaptcha_secret()
{
    $file = $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/secrets.php';
    if (!is_file($file)) {
        return '';
    }

    $secrets = include $file;
    if (!is_array($secrets)) {
        return '';
    }

    return trim((string)($secrets['smartcaptcha_secret'] ?? ''));
}