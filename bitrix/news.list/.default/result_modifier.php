<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

$obEnum = new \CUserFieldEnum;
$rsEnum = $obEnum->GetList(array(), array("USER_FIELD_NAME" => 'UF_OBJECT_TYPE'));
$point_types = array();
while($arEnum = $rsEnum->Fetch())
{
	$point_types[$arEnum["ID"]] = $arEnum["XML_ID"];
}

$arResult['marks'] = [];

\Bitrix\Main\Loader::includeModule("highloadblock");
$hlblock = Bitrix\Highloadblock\HighloadBlockTable::getList([
    'filter' => ['=NAME' => 'Offices']
])->fetch();
$obEntity = Bitrix\Highloadblock\HighloadBlockTable::compileEntity($hlblock);
$strEntityDataClass = $obEntity->getDataClass();
$rsData = $strEntityDataClass::getList(array(
    'select' => array('ID', 'UF_OFFICE_ID', 'UF_CITY', 'UF_XML_ID'),
    'filter' => array('UF_ACTIVE' => 1)
));
$officesList = [];
$officesListByXmlID = [];
while ($office = $rsData->Fetch()) {
    $officesList[$office['ID']] = $office;
    $officesListByXmlID[$office['UF_XML_ID']] = $office;
}

$arResult['sections'] = [];
$resSection = \CIBlockSection::getList(
    array('NAME' => 'ASC', 'SORT' => 'ASC', 'ID' => 'ASC'),
    array('IBLOCK_ID' => (int)$arParams['IBLOCK_ID'], 'ACTIVE' => 'Y'),
    false,
    array('ID', 'NAME', 'SECTION_PAGE_URL', 'UF_*'),
    false
);


while ($arSection = $resSection->GetNext()) {
    $arSection['SHORT_NAME'] = trim(str_replace(['Территориальное управление', '«', '»'], '', $arSection['NAME']));
    $arResult['sections'][$arSection['ID']] = $arSection;
    
    if ($arSection['UF_MAP_POINT_LAT'] && $arSection['UF_MAP_POINT_LON']) { 

        $arResult['marks'][$arSection['ID']] = [
            'coords' => [$arSection['UF_MAP_POINT_LAT'], $arSection['UF_MAP_POINT_LON']],
            'name' => $arSection['NAME'],
            'url' => $arSection['SECTION_PAGE_URL'],
            'address' => $arSection['UF_ADDRESS'],
            'phone' => $arSection['UF_PHONE'],
            'time' => $arSection['UF_HOURS'],
            'time_infomat' => $arSection['UF_INFOMAT_TIME'],
            'queue_time' => $arSection['UF_WAIT_TIME'],
            'paypoint' => '',
            'type' => 'office',
            'object_type' => $point_types[$arSection['UF_OBJECT_TYPE']],
            'office_id' => $arSection['ID'],
            'works_on_weekends' => ($arSection['UF_WORKS_ON_WEEKENDS'] ? 'Y' : ''),
            'route_link' => 'https://yandex.ru/maps/?rtext=~' . $arSection['UF_MAP_POINT_LAT'] . ',' . $arSection['UF_MAP_POINT_LON'],
            'pz_city' => '',
            'pz_branch' => '',
	];

	if(!empty($officesList[$arSection['UF_PZ_LINK']])) {
        	$arResult['marks'][$arSection['ID']]['pz_city'] = $officesList[$arSection['UF_PZ_LINK']]['UF_CITY'];
        	$arResult['marks'][$arSection['ID']]['pz_branch'] = $officesList[$arSection['UF_PZ_LINK']]['UF_OFFICE_ID'];
    	}

    }
}

if ($arResult['ITEMS']) {
    foreach ($arResult['ITEMS'] as $arItem) {
        if (isset($arResult['marks'][$arItem['IBLOCK_SECTION_ID']]) && $arItem['PROPERTIES']['ADDRESS']['VALUE']) {
            $arResult['marks'][$arItem['IBLOCK_SECTION_ID']]['paypoint'] .= $arItem['PROPERTIES']['ADDRESS']['VALUE'] . '<br />';
        }

        //Эта часть кода просто для примера ставит половине меток время ожидания более 15 минут, потом тут бужет api
        if((int)$arItem['ID'] % 2 === 0) {
            $timeOzidat = 'more';
        } else {
            $timeOzidat = 'less';
        }
        
        if ($arItem['PROPERTIES']['COORDS']['VALUE']) {
            $objectType = 'Клиентский офис';
            if($arItem['PROPERTIES']['CASH']['VALUE'] == 'Касса')
                $objectType = 'Касса';
            if($arItem['PROPERTIES']['OBJECT_TYPE']['VALUE_XML_ID'] == 'digital_office' || $arItem['PROPERTIES']['OBJECT_TYPE']['VALUE_XML_ID'] == 'digital_infomat')
                $objectType = 'Цифровой офис';

	    $pointName = $objectType . ' ' . $arItem['NAME'];
            if($arItem['PROPERTIES']['OBJECT_TYPE']['VALUE_XML_ID'] == 'infomat'){
                $pointName = $arItem['NAME'];
            }
            $arResult['marks'][$arItem['IBLOCK_SECTION_ID'] . $arItem['ID']] = [
                'coords' => explode(',', $arItem['PROPERTIES']['COORDS']['VALUE']),
                'name' => $pointName,
                'url' => $arItem['DETAIL_PAGE_URL'],//$arResult['sections'][$arItem['IBLOCK_SECTION_ID']]['SECTION_PAGE_URL'],
                'address' => $arItem['PROPERTIES']['ADDRESS']['VALUE'],
                'phone' => $arItem['PROPERTIES']['PHONE']['VALUE'],
                'time' => $arItem['PROPERTIES']['WORKTIME']['VALUE'],
                'time_infomat' => $arItem['PROPERTIES']['INFOMAT_TIME']['VALUE'],
                'queue_time' => $arItem['PROPERTIES']['WAIT_TIME']['VALUE'],
                'paypoint' => '',
                'type' => 'point',
                'object_type' => $arItem['PROPERTIES']['OBJECT_TYPE']['VALUE_XML_ID'],
                'office_id' => $arItem['IBLOCK_SECTION_ID'],
                'works_on_weekends' => ($arItem['PROPERTIES']['WORKS_ON_WEEKENDS']['VALUE'] ? 'Y' : ''),
                'route_link' => 'https://yandex.ru/maps/?rtext=~' . $arItem['PROPERTIES']['COORDS']['VALUE'],
           	'pz_city' => '',
            	'pz_branch' => '', 
	   ];

	   if(!empty($officesListByXmlID[$arItem['PROPERTIES']['PZ_PAGE_LINK']['VALUE']])) {
                $arResult['marks'][$arItem['IBLOCK_SECTION_ID'] . $arItem['ID']]['pz_city'] = $officesListByXmlID[$arItem['PROPERTIES']['PZ_PAGE_LINK']['VALUE']]['UF_CITY'];
                $arResult['marks'][$arItem['IBLOCK_SECTION_ID'] . $arItem['ID']]['pz_branch'] = $officesListByXmlID[$arItem['PROPERTIES']['PZ_PAGE_LINK']['VALUE']]['UF_OFFICE_ID'];
            }
        }
    }
}

if ($arResult['marks']) {
    foreach ($arResult['marks'] as $arMarkKey => $arMark) {
        $arResult['marks'][$arMarkKey]['key'] = $arMarkKey;
        if ($arMark) {
            foreach ($arMark as $key => $val) {
                $arResult['marks'][$arMarkKey][$key] = str_replace(["\r\n", "\r", "\n"], '<br />', str_replace(["'", '"'], '', $val));
            }
        }
    }
    
    sort($arResult['marks']);
}
