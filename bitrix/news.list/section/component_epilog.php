<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

$GLOBALS['pageHeaderClass'] = 'container relative news-type';
$GLOBALS['pageHeaderInClass'] = 'in3 page-head news-head';
$GLOBALS['pageClass'] = 'container';
$GLOBALS['pageInClass'] = '';

$GLOBALS['SECTION_NAME'] = $arResult["SECTION_NAME"];

\Bitrix\Main\Page\Asset::getInstance()->addJs('https://api-maps.yandex.ru/2.1/?lang=ru_RU');
