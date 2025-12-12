<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

//echo '<pre>'; print_r($arResult); echo '</pre>';die();

$arResult["SECTION_NAME"] = $arResult["SECTION"]["PATH"][0]["NAME"];
$this->__component->SetResultCacheKeys(['SECTION_NAME']);


$obEnum = new \CUserFieldEnum;
$rsEnum = $obEnum->GetList(array(), array("USER_FIELD_NAME" => 'UF_OBJECT_TYPE'));
$point_types = array();
while($arEnum = $rsEnum->Fetch())
{
    $point_types[$arEnum["ID"]] = $arEnum["XML_ID"];
}

$resSection = \CIBlockSection::getList(
    array('SORT' => 'ASC'),
    array('IBLOCK_ID' => (int)$arParams['IBLOCK_ID'], 'ID' => (int)$arResult["SECTION"]["PATH"][0]["ID"]),
    false,
    array('ID', 'NAME', 'SECTION_PAGE_URL', 'UF_*'),
    false
);
$arResult['section'] = $resSection->GetNext();

if($arResult['section']['UF_PZ_LINK']) {
    \Bitrix\Main\Loader::includeModule("highloadblock");
    $hlblock = Bitrix\Highloadblock\HighloadBlockTable::getList([
        'filter' => ['=NAME' => 'Offices']
    ])->fetch();
    $obEntity = Bitrix\Highloadblock\HighloadBlockTable::compileEntity($hlblock);
    $strEntityDataClass = $obEntity->getDataClass();
    $rsData = $strEntityDataClass::getList(array(
        'select' => array('ID', 'UF_OFFICE_ID', 'UF_CITY'),
        'filter' => array('=ID' => $arResult['section']['UF_PZ_LINK'])
    ));
    if ($arPzItem = $rsData->Fetch()) {
        $arResult['section']['UF_PZ_LINK'] = $arPzItem;
    }
}

if($arResult['PROPERTIES']['WORKLOAD_SHEDULE']['VALUE'])
{
    $element = CIBlockElement::GetByID($arResult['PROPERTIES']['WORKLOAD_SHEDULE']['VALUE']);
    if($elementFields = $element->GetNext()) {
        $workLoadShedulePreviewPictureId = $elementFields['PREVIEW_PICTURE'];
        if($workLoadShedulePreviewPictureId) {
            $arResult['PROPERTIES']['WORKLOAD_SHEDULE']['WORKLOAD_SHEDULE_PICTURE'] = \CFile::ResizeImageGet(
                $workLoadShedulePreviewPictureId,
                ["width"=>523,"height"=>523]
            );
            $arResult['PROPERTIES']['WORKLOAD_SHEDULE']['WORKLOAD_SHEDULE_PICTURE_BIG'] = CFile::ResizeImageGet($workLoadShedulePreviewPictureId,["width"=>1920,"height"=>2000])['src'];
        }
    }
}

$arFiles = ['POINT_FILE', 'REQ_FILE'];
if ($arFiles) {
    foreach ($arFiles as $arFile) {
        if ($arResult['PROPERTIES'][$arFile]['VALUE']) {
            $arResult['PROPERTIES'][$arFile]['VALUE'] = CFile::GetFileArray($arResult['PROPERTIES'][$arFile]['VALUE']);
            $arResult['PROPERTIES'][$arFile]['VALUE']['ext'] = pathinfo($arResult['PROPERTIES'][$arFile]['VALUE']['SRC'], PATHINFO_EXTENSION);
            $arResult['PROPERTIES'][$arFile]['VALUE']['size'] = round($arResult['PROPERTIES'][$arFile]['VALUE']['FILE_SIZE'] / 1024);
        }
    }
}

$arResult['ITEMS_CENTER_COORDS'] = '';


if($arResult['PROPERTIES']['PZ_PAGE_LINK']['VALUE']) {
    \Bitrix\Main\Loader::includeModule("highloadblock");
    $hlblock = Bitrix\Highloadblock\HighloadBlockTable::getList([
        'filter' => ['=NAME' => 'Offices']
    ])->fetch();
    $obEntity = Bitrix\Highloadblock\HighloadBlockTable::compileEntity($hlblock);
    $strEntityDataClass = $obEntity->getDataClass();
    $rsData = $strEntityDataClass::getList(array(
        'select' => array('ID', 'UF_OFFICE_ID', 'UF_CITY'),
        'filter' => array('=UF_XML_ID' => $arResult['PROPERTIES']['PZ_PAGE_LINK']['VALUE'])
    ));
    if ($arPzItem = $rsData->Fetch()) {
        $arResult['PROPERTIES']['PZ_PAGE_LINK']['VALUE'] = $arPzItem;
    }
}

$rsElements = CIBlockElement::GetList([], ['IBLOCK_ID' => $arResult['IBLOCK_ID'], 'ACTIVE' => 'Y', 'SECTION_ID' => $arResult["SECTION"]["PATH"][0]["ID"]]);
while($el = $rsElements->GetNextElement()) {
    $arItem = $el->GetFields();

    $arItem['PROPERTIES'] = $el->GetProperties();
    if(!empty($arItem['PROPERTIES']['PZ_PAGE_LINK']['VALUE'])) {
        \Bitrix\Main\Loader::includeModule("highloadblock");
        $hlblock = Bitrix\Highloadblock\HighloadBlockTable::getList([
            'filter' => ['=NAME' => 'Offices']
        ])->fetch();
        $obEntity = Bitrix\Highloadblock\HighloadBlockTable::compileEntity($hlblock);
        $strEntityDataClass = $obEntity->getDataClass();
        $rsData = $strEntityDataClass::getList(array(
            'select' => array('ID', 'UF_OFFICE_ID', 'UF_CITY', 'UF_ACTIVE'),
            'filter' => array('UF_XML_ID' => $arItem['PROPERTIES']['PZ_PAGE_LINK']['VALUE'], 'UF_ACTIVE' => 1)
        ));
        if ($arPzItem = $rsData->Fetch()) {
            $arItem['PROPERTIES']['PZ_PAGE_LINK']['VALUE'] = $arPzItem;
        }

    }

    $pointName = 'Клиентский офис ' . $arItem['NAME'];
    if($arItem['PROPERTIES']['CASH']['VALUE'] == 'Касса')
        $pointName = 'Касса ' . $arItem['NAME'];
    if($arItem['PROPERTIES']['OBJECT_TYPE']['VALUE_XML_ID'] == 'digital_office')
        $pointName = 'Цифровой офис ' . $arItem['NAME'];

    $arItem['NAME'] = $pointName;

    $arResult['ITEMS'][] = $arItem;
}

if (isset($arResult['section']['UF_MAP_POINT_LAT']) && $arResult['section']['UF_MAP_POINT_LAT'] && isset($arResult['section']['UF_MAP_POINT_LON']) && $arResult['section']['UF_MAP_POINT_LON']) {
    // добавляем на карту территориальное управление
    $tuItem['NAME'] = $arResult['section']['NAME'];
    $tuItem['DETAIL_PAGE_URL'] = $arResult['section']['SECTION_PAGE_URL'];
    $tuItem['PROPERTIES']['COORDS']['VALUE'] = $arResult['section']['UF_MAP_POINT_LAT'].",".$arResult['section']['UF_MAP_POINT_LON'];
    $tuItem['PROPERTIES']['ADDRESS']['~VALUE'] = nl2br($arResult['section']['UF_ADDRESS']);
    $tuItem['PROPERTIES']['ADDRESS']['VALUE'] = $arResult['section']['UF_ADDRESS'];
    // $tuItem['PROPERTIES']['WORKTIME']['VALUE'] = nl2br($arResult['section']['UF_HOURS']);
    $tuItem['PROPERTIES']['WORKTIME']['VALUE'] = $arResult['section']['UF_HOURS'];
    $tuItem['PROPERTIES']['WAIT_TIME']['VALUE'] = $arResult['section']['UF_WAIT_TIME'];
    $tuItem['PROPERTIES']['PHONE']['VALUE'] = nl2br($arResult['section']['UF_PHONE']);
    $tuItem['PROPERTIES']['OBJECT_TYPE']['VALUE_XML_ID'] = $point_types[$arResult['section']['UF_OBJECT_TYPE']];
    $tuItem['PROPERTIES']['INFOMAT_TIME']['VALUE'] = $arResult['section']['INFOMAT_TIME'];
    $tuItem['PROPERTIES']['PZ_PAGE_LINK']['VALUE'] = $arResult['section']['UF_PZ_LINK'];
    $tuItem['IS_TU'] = true;
    array_unshift($arResult['ITEMS'],$tuItem);
    // конец добавления территориального управления
}

if ($arResult['ITEMS']) {


    unset($arItem);
    foreach ($arResult['ITEMS'] as $key => $arItem) {
        if($arResult['ID'] == $arItem['ID']) {
            $arResult['ITEMS'][$key]['DETAIL_PAGE_URL'] = '';
        }
        if (!$arResult['ITEMS_CENTER_COORDS'] && $arItem['PROPERTIES']['COORDS']['VALUE']) {
            $arResult['ITEMS_CENTER_COORDS'] = $arItem['PROPERTIES']['COORDS']['VALUE'];
        }
    }
}

$officeType = $arResult['PROPERTIES']['OBJECT_TYPE']['VALUE_XML_ID'];
if ($officeType == 'infomat') {
    $arResult['TYPE'] = 'Инфомат';
} elseif ($officeType == 'digital_office' || $officeType == 'digital_infomat') {
    $arResult['TYPE'] = 'Цифровой офис';
}

if(empty($arResult['TYPE'])){
    $arResult['TYPE'] = 'Клиентский офис';
}