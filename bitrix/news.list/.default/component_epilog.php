<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

$GLOBALS['pageHeaderClass'] = 'container';
$GLOBALS['pageHeaderInClass'] = 'page-head';
$GLOBALS['pageClass'] = 'container';
$GLOBALS['pageInClass'] = 'page-content';

\Bitrix\Main\Page\Asset::getInstance()->addJs('https://api-maps.yandex.ru/2.1/?lang=ru_RU&apikey=' . YAMAPS_APIKEY);
\Bitrix\Main\Page\Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . '/scripts/panel.js');
