<?php
include($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

use Bitrix\Main\Loader;
use Bitrix\Main\Application;
use Bitrix\Main\Web\Json;

Loader::includeModule("iblock");

header('Content-Type: application/json');

const TMP_DIR = '/upload/tmp_feedback/';
const ALLOWED_EXT = ['pptx', 'pdf'];
const MAX_SIZE = 10 * 1024 * 1024; // 10 МБ

$request = Application::getInstance()->getContext()->getRequest();
$file = $request->getFile('application');

if (!$file || !is_array($file) || (int)($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
    echo \Bitrix\Main\Web\Json::encode(['success' => false, 'error' => 'Файл не получен']);
    die();
}

if ((int)$file['size'] > MAX_SIZE) {
    echo \Bitrix\Main\Web\Json::encode(['success' => false, 'error' => 'Файл слишком большой']);
    die();
}

$originalName = $file['name'];
$tmpName = $file['tmp_name'];

$ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
if (!in_array($ext, ALLOWED_EXT, true)) {
    echo \Bitrix\Main\Web\Json::encode(['success' => false, 'error' => 'Недопустимый тип файла']);
    die();
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($tmpName);

$fileArray = [
    'name' => $originalName,
    'type' => $mime,
    'tmp_name' => $tmpName,
    'size' => $file['size'],
];

$fileId = \CFile::SaveFile($fileArray, 'tmp_feedback');
if (!$fileId) {
    echo \Bitrix\Main\Web\Json::encode(['success' => false, 'error' => 'Не удалось сохранить файл']);
    die();
}

echo \Bitrix\Main\Web\Json::encode(['result' => 'ok', 'token' => $fileId]);
die();