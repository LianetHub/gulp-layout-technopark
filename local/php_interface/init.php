<?php

use Bitrix\Main\Loader;

$pathClasses = "/local/php_interface/classes/";
Loader::registerAutoLoadClasses(null, [
    'US\Helpers\Webp'       => $pathClasses.'Webp.php',
]);

require_once($_SERVER["DOCUMENT_ROOT"]."/local/php_interface/include/functions.php");

if (!function_exists('custom_mail') && COption::GetOptionString("webprostor.smtp", "USE_MODULE") == "Y")
{
    function custom_mail($to, $subject, $message, $additional_headers='', $additional_parameters='')
    {
        if(CModule::IncludeModule("webprostor.smtp"))
        {
            $smtp = new CWebprostorSmtp("s1");
            $result = $smtp->SendMail($to, $subject, $message, $additional_headers, $additional_parameters);

            if($result)
                return true;
            else
                return false;
        }
    }
}