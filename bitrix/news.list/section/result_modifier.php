<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

$obEnum = new \CUserFieldEnum;
$rsEnum = $obEnum->GetList(array(), array("USER_FIELD_NAME" => 'UF_OBJECT_TYPE'));
$point_types = array();
while($arEnum = $rsEnum->Fetch())
{
	$point_types[$arEnum["ID"]] = $arEnum["XML_ID"];
}

$arResult["SECTION_NAME"] = $arResult["SECTION"]["PATH"][0]["NAME"];
$this->__component->SetResultCacheKeys(['SECTION_NAME']);


$resSection = \CIBlockSection::getList(
    array('SORT' => 'ASC'),
    array('IBLOCK_ID' => (int)$arParams['IBLOCK_ID'], 'ID' => (int)$arResult["SECTION"]["PATH"][0]["ID"]),
    false,
    array('ID', 'NAME', 'SECTION_PAGE_URL', 'UF_*'),
    false
);
$arResult['section'] = $resSection->GetNext();

if($arResult['section']['UF_WORKLOAD_SHEDULE'])
{
    $workLoadShedulePreviewPictureId = CIBlockElement::GetByID($arResult['section']['UF_WORKLOAD_SHEDULE'])->GetNext()['PREVIEW_PICTURE'];
    $arResult['section']['WORKLOAD_SHEDULE_PICTURE'] = CFile::ResizeImageGet($workLoadShedulePreviewPictureId,["width"=>523,"height"=>523])['src'];
    $arResult['section']['WORKLOAD_SHEDULE_PICTURE_BIG'] = CFile::ResizeImageGet($workLoadShedulePreviewPictureId,["width"=>1920,"height"=>2000])['src'];
    
}

$arFiles = ['UF_POINT_FILE', 'UF_REQ_FILE'];
if ($arFiles) {
    foreach ($arFiles as $arFile) {
        if ($arResult['section'][$arFile]) {
            $arResult['section'][$arFile . '_INFO'] = CFile::GetFileArray($arResult['section'][$arFile]);
            $arResult['section'][$arFile . '_INFO']['ext'] = pathinfo($arResult['section'][$arFile . '_INFO']['SRC'], PATHINFO_EXTENSION);
            $arResult['section'][$arFile . '_INFO']['size'] = round($arResult['section'][$arFile . '_INFO']['FILE_SIZE'] / 1024);
        }
    }
}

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
foreach($arResult['ITEMS'] as &$arItem) {
    $pointName = 'Клиентский офис ' . $arItem['NAME'];
    if($arItem['PROPERTIES']['CASH']['VALUE'] == 'Касса')
        $pointName = 'Касса ' . $arItem['NAME'];
    if($arItem['PROPERTIES']['OBJECT_TYPE']['VALUE_XML_ID'] == 'digital_office')
        $pointName = 'Цифровой офис ' . $arItem['NAME'];

    $arItem['NAME'] = $pointName;

    if(!empty($arItem['PROPERTIES']['PZ_PAGE_LINK']['VALUE'])) {
        \Bitrix\Main\Loader::includeModule("highloadblock");
        $hlblock = Bitrix\Highloadblock\HighloadBlockTable::getList([
            'filter' => ['=NAME' => 'Offices']
        ])->fetch();
        $obEntity = Bitrix\Highloadblock\HighloadBlockTable::compileEntity($hlblock);
        $strEntityDataClass = $obEntity->getDataClass();
        $rsData = $strEntityDataClass::getList(array(
            'select' => array('ID', 'UF_OFFICE_ID', 'UF_CITY'),
            'filter' => array('UF_XML_ID' => $arItem['PROPERTIES']['PZ_PAGE_LINK']['VALUE'])
        ));
        if ($arPzItem = $rsData->Fetch()) {
            $arItem['PROPERTIES']['PZ_PAGE_LINK']['VALUE'] = $arPzItem;
        }
    }
}

$arResult['ITEMS_CENTER_COORDS'] = '';

if (isset($arResult['section']['UF_MAP_POINT_LAT']) && $arResult['section']['UF_MAP_POINT_LAT'] && isset($arResult['section']['UF_MAP_POINT_LON']) && $arResult['section']['UF_MAP_POINT_LON']) {
    // добавляем на карту территориальное управление
    $tuItem['NAME'] = $arResult['section']['NAME'];
    $tuItem['DETAIL_PAGE_URL'] = '';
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
    foreach ($arResult['ITEMS'] as $arItem) {
        if (!$arResult['ITEMS_CENTER_COORDS'] && $arItem['PROPERTIES']['COORDS']['VALUE']) {
            $arResult['ITEMS_CENTER_COORDS'] = $arItem['PROPERTIES']['COORDS']['VALUE'];
        }
    }
}

//if($_GET['admin'] == 'y') {echo'<pre>'; print_r($arResult); echo '</pre>';}
