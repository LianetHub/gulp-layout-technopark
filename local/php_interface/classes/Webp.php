<?php

namespace US\Helpers;

/**
 * Class Webp для работы с картинками в webp формате
 *
 * @package Sibagro\Helpers
 */
class Webp
{
    /**
     * Метод проверяет наличие картинки в другом формате и возвращает в webp
     * Если картинка в webp не найден попытается ее сгенерировать
     *
     * @param string|null $path
     *
     * @return string
     */
    public static function get(?string $path): string
    {
        if (empty($path)) {
            return '';
        }
        $filePath[0] = substr($path, 0, strripos($path, '.', - 1));
        $webpPath    = $filePath[0] . '.webp';
        if (! file_exists($_SERVER['DOCUMENT_ROOT'] . $webpPath)) {
            self::create($path);
        }
        return $webpPath;
    }

    /**
     * Метод создает картинку в webp
     *
     * @param string|null $path
     *
     * @return string
     */
    public static function create(?string $path): string
    {
        $filePath[0] = substr($path, 0, strripos($path, '.', - 1));
        $filePath[1] = substr($path, strripos($path, '.', - 1) + 1);

        $webpPath = $filePath[0] . '.webp';
#        echo $filePath[0];
        $command = '';
        if ($filePath[1] == 'jpg' || $filePath[1] == 'jpeg' || $filePath[1] == 'JPG') {
            $command = 'cwebp -quiet -q 90 ' . $_SERVER['DOCUMENT_ROOT'] . $path . ' -o ' . $_SERVER['DOCUMENT_ROOT'] . $webpPath;
        } elseif ($filePath[1] == 'png' || $filePath[1] == 'PNG') {
            $command = 'cwebp -quiet -lossless ' . $_SERVER['DOCUMENT_ROOT'] . $path . ' -o ' . $_SERVER['DOCUMENT_ROOT'] . $webpPath;
        }

        exec($command, $output, $resultCode);

        print "resultCode = $resultCode";

        return empty($output) ? $webpPath : $path;
    }
}