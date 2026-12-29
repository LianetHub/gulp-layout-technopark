<?php
include($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");

use Bitrix\Main\Loader;

Loader::includeModule("iblock");

$token = $_POST['smart-token'] ?? '';
$secretKey = get_smartcaptcha_secret();

if ($secretKey === '') {
    echo \Bitrix\Main\Web\Json::encode([
        'status' => 'error',
        'title' => 'captcha',
        'message' => 'Не удалось пройти проверку. Обновите страницу и попробуйте снова.',
    ]);
    die;
}

$ch = curl_init('https://smartcaptcha.yandexcloud.net/validate');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'secret' => $secretKey,
    'token' => $token,
    'ip' => $_SERVER['REMOTE_ADDR'],
]));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);

if (empty($token) || !is_array($data) || ($data['status'] ?? '') !== 'ok') {
    echo \Bitrix\Main\Web\Json::encode([
        'status' => 'error',
        'title' => 'captcha',
        'message' => 'Не удалось пройти проверку. Обновите страницу и попробуйте снова.',
    ]);
    die;
}

$request = \Bitrix\Main\Context::getCurrent()->getRequest();
$form_data = $request->getPostList()->toArray();

$PROP = [];
$el = new CIBlockElement;

$name = $form_data['name'];
$PROP["EMAIL"] = $form_data["email"];
$PROP["COMMENT"] = $form_data["comment"];
$PROP["FORM_TITLE"] = $form_data["form-title"];
$PROP["URL"] = $_SERVER['HTTP_REFERER'] ?? '';

$arLoadProductArray = [
    "IBLOCK_ID" => 26,
    "PROPERTY_VALUES" => $PROP,
    "NAME" => $name,
    "ACTIVE" => "Y",
];

$arr_result = [
    'status' => 'success',
    'title' => 'Спасибо',
    'message' => 'Ваше обращение успешно отправлено!',
];

if (!$PRODUCT_ID = $el->Add($arLoadProductArray)) {
    $arr_result = [
        'status' => 'error',
        'title' => 'Ошибка',
        'message' => 'Произошла ошибка',
    ];
} else {
    $arEventFields = [
        "NAME" => $name,
        "PHONE" => $PROP["PHONE"],
        "EMAIL_USER" => $PROP["EMAIL"],
        "FORM_TITLE" => $PROP["FORM_TITLE"],
        "URL" => $PROP["URL"],
        "COMMENT" => $PROP["COMMENT"],
    ];

    CEvent::SendImmediate("FEEDBACK", 's1', $arEventFields, "N");
}

echo \Bitrix\Main\Web\Json::encode($arr_result);
