<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
?>

<script src="<?=SITE_TEMPLATE_PATH?>/scripts/panel.js"></script>

<?$this->SetViewTarget('pageHeader');?>
    <a href="<?= $arResult['SECTION']['PATH'][0]['LIST_PAGE_URL']; ?>" class="podrob back-link">
        <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M21 10.9999H1M1 10.9999L7 4.99994M1 10.9999L7 16.9999" stroke="#1B3F6E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        Назад
    </a>
<?$this->EndViewTarget();?>

<?
  $id = $arResult['section']['ID'];
  $name = $arResult['section']['NAME'];
  $jsonUrl = '/chart/office/'.$id.'.json';
?>

<div class="news-type ofice-type">
    <div class="in office-page__container">
        <div class="office-page__contacts">
            <img src="<?=$arResult['section']['WORKLOAD_SHEDULE_PICTURE_BIG']?>" class="shedule_big">

            <div class="ofice-contact">
                <div class="contact-wrap">
                    <div class="contact-block">
                        <div class="date">Адрес:</div>
                        <div class="big-text"><?= nl2br($arResult['section']['UF_ADDRESS']); ?></div>
                    </div>
                    <div class="contact-block big-contact-block-2 contact-block__time">
                        <?if($arResult['section']['UF_INFOMAT_TIME']){?>
                        <div class="show-infomat">
                            <div class="date">
                                Режим работы инфомата*:
                            </div>
                            <div class="block-hint">
                                <b>Инфомат  —</b> это интерактивное устройство, <br>для самообслуживания и получения видео-консультации
                            </div>
                        </div>
                        <div class="big-text">
                            <?=$arResult['section']['UF_INFOMAT_TIME']?>
                        </div>
                        <br>
                        <?}?>
                        <div class="date">Время ожидания в офисе:</div>
                        <?if($arResult['section']['UF_WAIT_TIME'] !== "" && $arResult['section']['UF_WAIT_TIME'] !== null){?>
                            <?if($arResult['section']['UF_WAIT_TIME'] >= 15){?>
                            <div class="big-text color-red">
                                Время ожидания более 15 минут
                            </div>
                            <?} else {?>
                            <div class="big-text color-green">
                                Время ожидания менее 15 минут
                            </div>
                            <?}?>
                        <?} else {?>
                            <div class="big-text">
                                Данные о времени ожидания отсутствуют
                            </div>
                        <?}?>
			<? if($arResult['section']['UF_PZ_LINK']['UF_CITY'] && $arResult['section']['UF_PZ_LINK']['UF_OFFICE_ID']): ?>
                            <a href="/moytalon/?city=<?=$arResult['section']['UF_PZ_LINK']['UF_CITY']?>&branch=<?=$arResult['section']['UF_PZ_LINK']['UF_OFFICE_ID']?>" class="signup-online button">Запишись онлайн</a>
                        <? endif; ?>
                    </div>
                    <? if ($arResult['section']['UF_HOURS']): ?>
                        <div class="contact-block">
                            <div class="date">Режим работы офиса:</div>
                            <div class="big-text"><?= nl2br($arResult['section']['UF_HOURS']); ?></div>
                        </div>
                    <? endif; ?>
                    <? if ($arResult['section']['UF_HEAD']): ?>
                        <div class="contact-block big-contact-block-2 contact-block__supervisor">
                            <div class="date">Руководитель управления:</div>
                            <div class="big-text"><?= nl2br($arResult['section']['UF_HEAD']); ?></div>
                            <div class="contact-text"><?= nl2br($arResult['section']['UF_HEAD_HOURS']); ?></div>
                        </div>
                    <? endif; ?>
                    <? if ($arResult['section']['UF_PHONE']): ?>
                        <div class="contact-block big-contact-block-2 contact-block__telephone">
                            <div class="date">Телефон:</div>
                            <div class="big-text"><?= nl2br($arResult['section']['UF_PHONE']); ?></div>
                        </div>
                    <? endif; ?>
                </div>
                <a href="/faq/preimushchestva-ispolzovaniya-onlayn-servisov-mosobleirts/" class="button ofice-contact-button">Решить вопрос онлайн</a>
            </div>
        </div>

        <?if (file_exists($_SERVER["DOCUMENT_ROOT"] . "/local/templates/softmajor_new/include_areas/diagram-widget/diagram-widget.php")){?>
            <div class="office-page__widget">
                <?include_once($_SERVER["DOCUMENT_ROOT"] . "/local/templates/softmajor_new/include_areas/diagram-widget/diagram-widget.php");?>
            </div>
        <?}?>
    </div>

    <div class="in3">
        <div class="ofice-banners">
            <div class="one-banner">
                <div class="one-banner-text">
                    <div class="big-text">
                        Как добраться до офиса
                    </div>
                    Посмотреть маршрут на карте
                </div>
                <div class="one-banner-bottom">
                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_258_7002)">
                            <path
                                d="M3.92819 18.071L18.0703 3.92887M18.0703 3.92887H9.58504M18.0703 3.92887V12.4142"
                                stroke="#1B3F6E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </g>
                        <defs>
                            <clipPath id="clip0_258_7002">
                                <rect width="22" height="22" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>
                </div>
                <a href="https://yandex.ru/maps/?rtext=~<?= $arResult['section']['UF_MAP_POINT_LAT']; ?>,<?= $arResult['section']['UF_MAP_POINT_LON']; ?>" target="_blank" class="max-link"></a>
            </div>
            <? if ($arResult['section']['UF_POINT_FILE_INFO']): ?>
                <div class="one-banner">
                    <div class="one-banner-text">
                        <div class="big-text">
                            Точки приема платежей
                        </div>
                        Скачать адреса приема платежей по ЕПД
                    </div>
                    <div class="one-banner-bottom">
                        <svg width="23" height="22" viewBox="0 0 23 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M11.334 1L11.334 21M11.334 21L17.334 15M11.334 21L5.33398 15" stroke="#1B3F6E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span><?=$arResult['section']['UF_POINT_FILE_INFO']['ext']?> <?=$arResult['section']['UF_POINT_FILE_INFO']['size']?> kb</span>
                    </div>
                    <a href="<?=$arResult['section']['UF_POINT_FILE_INFO']['SRC']?>" class="max-link js-unformatable-link" download="Точки приема платежей"></a>
                </div>
            <? endif; ?>
            <? if ($arResult['section']['UF_REQ_FILE_INFO']): ?>
                <div class="one-banner">
                    <div class="one-banner-text">
                        <div class="big-text">
                            Реквизиты
                        </div>
                        Скачать реквизиты для оплаты ЕПД
                    </div>
                    <div class="one-banner-bottom">
                        <svg width="23" height="22" viewBox="0 0 23 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M11.334 1L11.334 21M11.334 21L17.334 15M11.334 21L5.33398 15" stroke="#1B3F6E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span><?=$arResult['section']['UF_REQ_FILE_INFO']['ext']?> <?=$arResult['section']['UF_REQ_FILE_INFO']['size']?> kb</span>
                    </div>
                    <a href="<?=$arResult['section']['UF_REQ_FILE_INFO']['SRC']?>" class="max-link js-unformatable-link" download="Реквизиты для оплаты ЕПД"></a>
                </div>
            <? endif; ?>
        </div>

        <? if ($arResult['section']['UF_REQ_TEXT']): ?>
            <div class="requisites">
                <h3>Реквизиты для оплаты единого платежного документа</h3>
                <div class="requisites__text">
                    <?if(!$arResult['section']['UF_REQ_TEXT_COLUMN']){?>
                        <p><?=nl2br($arResult['section']['UF_REQ_TEXT']);?></p>
                    <?} else{?>
                        <div class="flex">
                            <p class="half">
                                <?=nl2br($arResult['section']['UF_REQ_TEXT']);?>
                            </p>
                            <p class="half">
                                <?=nl2br($arResult['section']['UF_REQ_TEXT_COLUMN']);?>
                            </p>
                        </div>
                    <?}?>
                </div>
            </div>
        <? endif; ?>

        <a href="<?= $arResult['SECTION']['PATH'][0]['LIST_PAGE_URL']; ?>" class="back-link"></a>
    </div>
    
    <div class="news-banners page-offices">
        <div class="scroll-content-wrap">
            <?
            $GLOBALS['arrFilterBanners'] = ['=PROPERTY_OFFICE' => (int)$arResult['section']['ID']];
            ?>

            <?$APPLICATION->IncludeComponent(
                "bitrix:news.list",
                "banners",
                Array(
                    "ACTIVE_DATE_FORMAT" => "d.m.Y",
                    "ADD_SECTIONS_CHAIN" => "N",
                    "AJAX_MODE" => "N",
                    "AJAX_OPTION_ADDITIONAL" => "",
                    "AJAX_OPTION_HISTORY" => "N",
                    "AJAX_OPTION_JUMP" => "N",
                    "AJAX_OPTION_STYLE" => "Y",
                    "CACHE_FILTER" => "Y",
                    "CACHE_GROUPS" => "N",
                    "CACHE_TIME" => "36000000",
                    "CACHE_TYPE" => "A",
                    "CHECK_DATES" => "Y",
                    "DETAIL_URL" => "",
                    "DISPLAY_BOTTOM_PAGER" => "N",
                    "DISPLAY_DATE" => "Y",
                    "DISPLAY_NAME" => "Y",
                    "DISPLAY_PICTURE" => "Y",
                    "DISPLAY_PREVIEW_TEXT" => "Y",
                    "DISPLAY_TOP_PAGER" => "N",
                    "FIELD_CODE" => array("", ""),
                    "FILTER_NAME" => "arrFilterBanners",
                    "HIDE_LINK_WHEN_NO_DETAIL" => "N",
                    "IBLOCK_ID" => "21",
                    "IBLOCK_TYPE" => "content",
                    "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
                    "INCLUDE_SUBSECTIONS" => "Y",
                    "MESSAGE_404" => "",
                    "NEWS_COUNT" => "100",
                    "PAGER_BASE_LINK_ENABLE" => "N",
                    "PAGER_DESC_NUMBERING" => "N",
                    "PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
                    "PAGER_SHOW_ALL" => "N",
                    "PAGER_SHOW_ALWAYS" => "N",
                    "PAGER_TEMPLATE" => ".default",
                    "PAGER_TITLE" => "Новости",
                    "PARENT_SECTION" => "",
                    "PARENT_SECTION_CODE" => "",
                    "PREVIEW_TRUNCATE_LEN" => "",
                    "PROPERTY_CODE" => array("LINK", "", ""),
                    "SET_BROWSER_TITLE" => "N",
                    "SET_LAST_MODIFIED" => "N",
                    "SET_META_DESCRIPTION" => "N",
                    "SET_META_KEYWORDS" => "N",
                    "SET_STATUS_404" => "N",
                    "SET_TITLE" => "N",
                    "SHOW_404" => "N",
                    "SORT_BY1" => "SORT",
                    "SORT_BY2" => "ACTIVE_FROM",
                    "SORT_ORDER1" => "ASC",
                    "SORT_ORDER2" => "DESC",
                    "STRICT_SECTION_CHECK" => "N"
                )
            );?>

            <?$APPLICATION->IncludeComponent(
                "bitrix:main.include",
                "",
                Array(
                    "AREA_FILE_SHOW" => "file",
                    "AREA_FILE_SUFFIX" => "inc",
                    "COMPOSITE_FRAME_MODE" => "A",
                    "COMPOSITE_FRAME_TYPE" => "AUTO",
                    "EDIT_TEMPLATE" => "",
                    "PATH" => SITE_TEMPLATE_PATH . "/include_areas/actions_main.php"
                )
            );?>

            <?
            $GLOBALS['arrFilterOfficeNews'][] = [
                'LOGIC' => 'OR',
                ['!PROPERTY_SHOW_IN_OFFICES' => false],
                ['=PROPERTY_OFFICE' => (int)$arResult['SECTION']['PATH'][0]['ID']]
            ];
            ?>

            <?$APPLICATION->IncludeComponent(
                "bitrix:news.list",
                "news_other",
                Array(
                    "ACTIVE_DATE_FORMAT" => "d.m.Y",
                    "ADD_SECTIONS_CHAIN" => "N",
                    "AJAX_MODE" => "N",
                    "AJAX_OPTION_ADDITIONAL" => "",
                    "AJAX_OPTION_HISTORY" => "N",
                    "AJAX_OPTION_JUMP" => "N",
                    "AJAX_OPTION_STYLE" => "Y",
                    "CACHE_FILTER" => "Y",
                    "CACHE_GROUPS" => "N",
                    "CACHE_TIME" => "36000000",
                    "CACHE_TYPE" => "A",
                    "CHECK_DATES" => "Y",
                    "DETAIL_URL" => "",
                    "DISPLAY_BOTTOM_PAGER" => "N",
                    "DISPLAY_DATE" => "Y",
                    "DISPLAY_NAME" => "Y",
                    "DISPLAY_PICTURE" => "Y",
                    "DISPLAY_PREVIEW_TEXT" => "Y",
                    "DISPLAY_TOP_PAGER" => "N",
                    "FIELD_CODE" => array("", ""),
                    "FILTER_NAME" => "arrFilterOfficeNews",
                    "HIDE_LINK_WHEN_NO_DETAIL" => "N",
                    "IBLOCK_ID" => "7",
                    "IBLOCK_TYPE" => "content",
                    "INCLUDE_IBLOCK_INTO_CHAIN" => "N",
                    "INCLUDE_SUBSECTIONS" => "Y",
                    "MESSAGE_404" => "",
                    "NEWS_COUNT" => "3",
                    "PAGER_BASE_LINK_ENABLE" => "N",
                    "PAGER_DESC_NUMBERING" => "N",
                    "PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
                    "PAGER_SHOW_ALL" => "N",
                    "PAGER_SHOW_ALWAYS" => "N",
                    "PAGER_TEMPLATE" => ".default",
                    "PAGER_TITLE" => "Новости",
                    "PARENT_SECTION" => "",
                    "PARENT_SECTION_CODE" => "",
                    "PREVIEW_TRUNCATE_LEN" => "",
                    "PROPERTY_CODE" => array("", ""),
                    "SET_BROWSER_TITLE" => "N",
                    "SET_LAST_MODIFIED" => "N",
                    "SET_META_DESCRIPTION" => "N",
                    "SET_META_KEYWORDS" => "N",
                    "SET_STATUS_404" => "N",
                    "SET_TITLE" => "N",
                    "SHOW_404" => "N",
                    "SORT_BY1" => "ACTIVE_FROM",
                    "SORT_BY2" => "ID",
                    "SORT_ORDER1" => "DESC",
                    "SORT_ORDER2" => "DESC",
                    "STRICT_SECTION_CHECK" => "N"
                )
            );?>
        </div>
    </div>
</div>

<div class="in news-type js-office-list">
    <? if ($arResult['ITEMS'] && $arResult['ITEMS_CENTER_COORDS']): ?>
        <div class="in3">
            <?$terrOkrug = mb_substr($arResult['section']['UF_ADDRESS'],0,mb_strpos($arResult['section']['UF_ADDRESS'],","))?>
            <h2 class="h1-text">Клиентские офисы <?=(strlen($terrOkrug)) ?" в ".$terrOkrug:"";?></h2>
                <ul class="office-list">
                <? foreach($arResult['ITEMS'] as $office){?>
                    <li>
                        <span class="office-list__item" data-coord="<?= $office['PROPERTIES']['COORDS']['VALUE'] ?>"><?=((isset($office['IS_TU'])&&$office['IS_TU']) ?"<b>Территориальное управление</b> ":"").($office['PROPERTIES']['OBJECT_TYPE']['VALUE_XML_ID'] == 'infomat' ? "<b>Инфомат</b> " : "").$office['PROPERTIES']['ADDRESS']['~VALUE']?></span>
                    </li>
                <?}?>
                </ul>
        </div>
        <div class="map ofice-map mb0" id="map2"></div>
        <script>
            $(document).ready(function () {

                var point_width = 65;
                var point_height = 65;
                var point_ofset1 = 32;
                var point_ofset2 = 65;
                var balon_ofset1 = 17;
                var balon_ofset2 = -45;

                if ($(window).width() <= 740) {
                    point_width = 28;
                    point_height = 28;
                    point_ofset1 = 14;
                    point_ofset2 = 28;
                    balon_ofset1 = 17;
                    balon_ofset2 = -20;
                }
                
                ymaps.ready(['Panel']).then(function () {
                    var myMap;
                    myMap = new ymaps.Map("map2", {
                        center: [<?= $arResult['ITEMS_CENTER_COORDS']; ?>],
                        zoom: 16,
                        controls: []
                    }, {
                        suppressMapOpenBlock: true
                    });

                    myMap.behaviors.disable('scrollZoom');
                    myMap.controls.add("zoomControl", {
                        position: { top: 15, left: 15 }
                    });
                    
                    <? foreach ($arResult['ITEMS'] as $arItem): ?>
                        <? if ($arItem['PROPERTIES']['COORDS']['VALUE']): ?>
                            var data = <?=json_encode($arItem)?>;
                            var arItem = {
                                id: data.ID,
                                name: data.NAME,
                                url: data.DETAIL_PAGE_URL,
                                address: data.PROPERTIES.ADDRESS.VALUE,
                                worktime: data.PROPERTIES.WORKTIME.VALUE,
                                waittime: data.PROPERTIES.WAIT_TIME.VALUE,
                                time_infomat: data.PROPERTIES.INFOMAT_TIME.VALUE,
                                phone: data.PROPERTIES.PHONE.VALUE,
                                object_type: data.PROPERTIES.OBJECT_TYPE.VALUE_XML_ID,
                                route_link: 'https://yandex.ru/maps/?rtext=~' + data.PROPERTIES.COORDS.VALUE,
                                pz_branch: data.PROPERTIES.PZ_PAGE_LINK?.VALUE?.UF_OFFICE_ID,
                                pz_city: data.PROPERTIES.PZ_PAGE_LINK?.VALUE?.UF_CITY,
                            }
			    
                            //Для примера по чётности ставится вренмя ожидания в очереди
                           
                            if(!arItem.object_type) {
                                arItem.object_type = 'office';
                            }
                            var phone = '', time = '', infomat = '', infomat_time = '', expectation = '', map_point_image = '', buttons = '';

                            if(arItem.phone) {
                                phone = `
                                    <div class="ballon__address">
                                        ${arItem.phone}
                                    </div>
                                `;
                            }
                            if(arItem.object_type != 'infomat') {
                                
                                if(arItem.waittime == '' || arItem.waittime === null) {
                                    expectation = `<div class="ballon__expectation">Данные о времени ожидания отсутствуют</div>`;
                                } else {
                                    if(arItem.waittime >= 15) {
                                        expectation = `<div class="ballon__expectation ballon__expectation--red">Время ожидания более 15 минут</div>`;
                                    } else {
                                        expectation = `<div class="ballon__expectation ballon__expectation--green">Время ожидания менее 15 минут</div>`;
                                    }
                                }
                                time = `График работы офиса:<br>${arItem.worktime}`; 
                                if(arItem.time_infomat){
                                    infomat_time = `
                                        <div>
                                            <span>Режим работы инфомата:</span><br>
                                            ${arItem.time_infomat || ''}
                                        </div>
                                    `;
                                }    
                                if(arItem.waittime >= 15) {
                                    map_point_image = '<?= SITE_TEMPLATE_PATH; ?>/img/map-point-bt.svg';
                                } else {
                                    map_point_image = '<?= SITE_TEMPLATE_PATH; ?>/img/map-point-mt.svg';
                                }                           
                            } else {
                                time = `График работы: ${arItem.time_infomat || ''}`;
                                map_point_image = '<?= SITE_TEMPLATE_PATH; ?>/img/map-point-infomat.svg';
                            }
                            if(arItem.object_type === 'infomat' || arItem.object_type === 'office_infomat') {
                                infomat = `
                                    <div class="ballon__informat">
                                        <div class="ballon__informat__ico">
                                            <img src="/local/templates/softmajor_new/img/infomat.svg" alt="">
                                        </div>
                                        <div class="ballon__informat__text">
                                            <div>
                                                <span>Инфомат  —</span>  это интерактивное устройство, <br>для самообслуживания и получения видео-консультации 
                                            </div>
                                            ${infomat_time || ''}
                                        </div>
                                    </div>
                                `;
                            }

                            button = `
                            <div class="ballon__more">
                                <span class="ballon__button">Подробнее</span>
                            </div>
                            `;

                            if(arItem.route_link) {
                                buttons = `
                                <div class="ballon__buttons">
                                    `;
				if(arItem.url) {
                                    buttons += `<a href="${arItem.url}" class="ballon__button">Подробнее</a>`;
                                }
                                if(arItem.pz_branch && arItem.pz_city) {
                                    buttons += `<a href="/moytalon/?city=${arItem.pz_city}&branch=${arItem.pz_branch}" class="ballon__button">Запишись онлайн</a>`;
                                }
                                buttons += `
                                    <a href="${arItem.route_link}" target="_blank" class="ballon__button">Как добраться</a>
                                </div>
                                `;
                            }

                            var myPlacemark = new ymaps.Placemark([<?= $arItem['PROPERTIES']['COORDS']['VALUE']; ?>], {
                                <?php /* hintContent: "<?= $arItem['PROPERTIES']['ADDRESS']['VALUE']; ?>", */ ?>
                                balloonContent: `
                                <div class="ballon">
                                    <div class="ballon__row ballon__top">
                                        <div class="ballon__left">
                                            <div class="ballon__title">
                                                ${arItem.name || ''}<br>
                                            </div>
                                            ${phone || ''}
                                            <div class="ballon__time">
                                                ${time || ''}
                                            </div>
                                        </div>
                                        <div class="ballon__right">
                                            <div class="ballon__image">
                                                <img src="/local/templates/softmajor_new/img/map-mosob-image.svg" alt="">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ballon__row ballon__bottom">
                                        <div class="ballon__left ballon__left_bottom">
                                            ${expectation || ''}
                                            ${infomat || ''}
                                            ${buttons || ''}
                                        </div>
                                    </div>
                                </div>
                                `,
                            }, {
                                hasBalloon: true,
                                balloonOffset:[balon_ofset1,balon_ofset2],
                                hideIconOnBalloonOpen: false,
                                iconLayout: 'default#image',
                                iconImageHref: map_point_image,
                                iconImageSize: [point_width, point_height],
                                iconImageOffset: [-point_ofset1, -point_ofset2]
                            });

                            myMap.geoObjects.add(myPlacemark);

                            var eventType = ($(window).width() >= 1024) ? 'hover' : 'click';

                            myMap.events.add(eventType, function (e) {
                                var target = e.get('target');
                                target.balloon.open(1);
                            });

                            myMap.events.add('click', function() {
                                myMap.balloon.close();
                            });

                        <? endif; ?>
                    <? endforeach; ?>

                    <? if(count($arResult['ITEMS']) > 1){?>
                    myMap.setBounds(myMap.geoObjects.getBounds(), {
                        zoomMargin: 100
                    });
                    <?}?>

                    $('.office-list__item').click(function(e) {
                        var coord = $(this).data('coord').split(',');
                        myMap.geoObjects.each(function(obj) {
                            var coordCurPlace = obj.geometry.getCoordinates();
                            if ((coord[0] == coordCurPlace[0]) && (coord[1] == coordCurPlace[1])) {
                                obj.events.fire('click', {
                                    coordPosition: obj.geometry.getCoordinates(),
                                    target: obj
                                });
                                myMap.setCenter([coord[0], coord[1]], 16);
                            }
                        })
                    });

                    $(document).on('click', '.ballon__more', function (e) {
                        var ballonClick = $(this).closest('.ballon');
                        var ballonBlock = $(this).closest('ymaps[class*="balloon "]');
                        var oldHeight = ballonClick.height();
                        ballonClick.find('.ballon__time').show();
                        ballonClick.find('.ballon__expectation').show();
                        ballonClick.find('.ballon__bottom').show().css('display','flex');
                        $(this).remove();
                        var newHeight = ballonClick.height();
                        ballonBlock.css('transform','translateY('+(Math.abs(newHeight - oldHeight) * -1)+'px)')
                    });
                });
            });
        </script>
    <? endif; ?>

    <div class="in3">
        <div class="news-bottom">
            <a href="<?= $arResult['SECTION']['PATH'][0]['LIST_PAGE_URL']; ?>" class="podrob back-link">
                <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M21 10.9999H1M1 10.9999L7 4.99994M1 10.9999L7 16.9999" stroke="#1B3F6E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                Все офисы ЕИРЦ
            </a>
        </div>
    </div>
</div>
