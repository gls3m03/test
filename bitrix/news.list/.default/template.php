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

<? if ($arResult['marks']): ?>
<form method="GET" action="" id="map-filter">
    <div class="filter-form ofice-filter-form">
	<!-- <div class="ofice-filter-form-item">
            <div class="search-form">
            	<input type="text" name="q" placeholder="Введите название офиса">
            	<button type="submit" class="js-map-filter-submit"></button>
            </div>
	</div> -->
        <div class="ofice-filter-form-item">
            <select name="office_id">
                <option value="" selected>Город</option>
                <? if ($arResult['sections']): ?>
                <? foreach($arResult['sections'] as $arSection): ?>
                <option value="<?= $arSection['ID']; ?>"><?= $arSection['SHORT_NAME']; ?></option>
                <? endforeach; ?>
                <? endif; ?>
            </select>
        </div>
        <div class="ofice-filter-form-item">
            <input type="text" name="metro" placeholder="Метро/МЦК/МЦД">
        </div>
    </div>
    <div class="filter-form-bottom">
        <!-- <label>
            <div class="checkbox-wrap">
                <input type="checkbox" name="point" checked>
                <div class="checkbox-name">Точка оплаты</div>
            </div>
        </label>
        <label>
            <div class="checkbox-wrap">
                <input type="checkbox" name="office" checked>
                <div class="checkbox-name">Управление</div>
            </div>
        </label> -->
        <div class="filter-form-bottom__col">
            <label>
                <div class="checkbox-wrap">
                    <input type="checkbox" name="works_on_weekends">
                    <div class="checkbox-name">Работает в выходные</div>
                </div>
            </label><br>
            <a href="" class="filter-reset js-map-filter-reset">Сбросить фильтры</a>
        </div>
        <div class="filter-form-bottom__col">
            <div class="filter_queue">
                <label class="filter_custom_check">
                    <input type="checkbox" name="less_time">
                    <div class="checkbox-name">Время ожидания менее 15 минут</div>
                </label>
                <label class="filter_custom_check filter_custom_check--more">
                    <input type="checkbox" name="more_time">
                    <div class="checkbox-name">Время ожидания более 15 минут</div>
                </label>
            </div>
        </div>
        <div class="filter-form-bottom__col">
		<div class="filter_queue">
            <label class="filter_custom_check filter_custom_check--infomat">
                <input type="checkbox" name="infomat">
                <div class="checkbox-name">Инфомат</div>
                <div class="block-hint">
                    <b>Инфомат  —</b> это интерактивное устройство, <br>для самообслуживания и получения видео-консультации
                </div>
            </label>
		<label class="filter_custom_check filter_custom_check--digital">
                    <input type="checkbox" name="digital_office">
                    <div class="checkbox-name">Цифровой офис</div>
                    <div class="block-hint">
                        <b>Цифровой офис  —</b> обслуживание через многофункциональные терминалы; консультация по видеосвязи; печать и отправка документов; приём показаний и оплата счетов.
                    </div>
                </label>
		</div>
        </div>
    </div>
</form>
<div class="map ofice-map" id="map"></div>
<script>
    
    var data = <?= json_encode($arResult['marks']); ?>;
    var marks = [];
    var myMap;
    
    $(document).ready(function () {

        point_width = 28;
        point_height = 28;
        point_ofset1 = 14;
        point_ofset2 = 28;

        ymaps.ready(['Panel']).then(function () {
            myMap = new ymaps.Map("map", {
                center: [55.742417, 38.176989],
                zoom: 10,
                controls: []
            }, {
                suppressMapOpenBlock: true
            });
            myMap.behaviors.disable('scrollZoom');
            myMap.controls.add("zoomControl", {
                position: { top: 15, left: 15 }
            });
            /* var panel = new ymaps.Panel();
            myMap.controls.add(panel, {
                float: 'left'
            }); */

            var collection = new ymaps.GeoObjectCollection(null, {
                hasBalloon: true,
                balloonOffset:[17,-20],
                hideIconOnBalloonOpen: false,
                iconLayout: 'default#image',
                iconImageSize: [point_width, point_height],
                iconImageOffset: [-point_ofset1, -point_ofset2]
            });

            for (var i = 0; i < data.length; i++) {
                if(!data[i].object_type){
                    data[i].object_type = 'office';
                }

                var expectation = '', time = '', infomat = '', infomat_time = '', map_point_image = '', button = '', buttons = '';
                
		        if (data[i].object_type == 'digital_office') {
                    if (data[i].queue_time >= 15) {
                        map_point_image = '<?= SITE_TEMPLATE_PATH; ?>/img/map-point-dg-red.svg';
                        expectation = `<div class="ballon__expectation ballon__expectation--red">Время ожидания более 15 минут</div>`;
                    } else {
                        map_point_image = '<?= SITE_TEMPLATE_PATH; ?>/img/map-point-dg-green.svg';
                        expectation = `<div class="ballon__expectation ballon__expectation--green">Время ожидания менее 15 минут</div>`;
                    }

                    time = `График работы офиса:<br>${data[i].time}`;
                    infomat_time = `
                        <div>
                            <span>Режим работы инфомата:</span><br>
                            ${data[i].time_infomat || ''}
                        </div>
                    `;

                } else if (data[i].object_type == 'infomat') {
                    time = `График работы: ${data[i].time_infomat || ''}`;
                    map_point_image = '<?= SITE_TEMPLATE_PATH; ?>/img/map-point-infomat.svg';
                } else {
                    if (data[i].queue_time == '') {
                        expectation = `<div class="ballon__expectation">Данные о времени ожидания отсутствуют</div>`;
                    } else {
                        if(data[i].queue_time >= 15) {
                            expectation = `<div class="ballon__expectation ballon__expectation--red">Время ожидания более 15 минут</div>`;
                        } else {
                            expectation = `<div class="ballon__expectation ballon__expectation--green">Время ожидания менее 15 минут</div>`;
                        }
                    }

                    time = `График работы офиса:<br>${data[i].time}`;
                    infomat_time = `
                        <div>
                            <span>Режим работы инфомата:</span><br>
                            ${data[i].time_infomat || ''}
                        </div>
                    `;

                    if (data[i].queue_time >= 15) {
                        map_point_image = '<?= SITE_TEMPLATE_PATH; ?>/img/map-point-bt.svg';
                    } else {
                        map_point_image = '<?= SITE_TEMPLATE_PATH; ?>/img/map-point-mt.svg';
                    }
                }

                if (data[i].object_type === 'infomat' || data[i].object_type === 'office_infomat' || data[i].object_type === 'digital_office') {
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

                /* if(data[i].url != '/ofisy-i-tochki-oplat/'){
                    button = `<a href="${data[i].url}" class="ballon__button">Подробнее</a>`;
                } */

                button = `
                    <div class="ballon__more">
                        <span class="ballon__button">Подробнее</span>
                    </div>
                `;

                if (data[i].url || data[i].route_link) {
                    buttons = `<div class="ballon__buttons">`;
                }

                if (data[i].url) {
                    buttons += `<a href="${data[i].url}" class="ballon__button">Подробнее</a>`;
                }

		        if (data[i].pz_branch && data[i].pz_city) {
                    buttons += `<a href="/moytalon/?city=${data[i].pz_city}&branch=${data[i].pz_branch}" class="ballon__button">Запишись онлайн</a>`;
                }

                if (data[i].route_link) {
                    buttons += `<a href="${data[i].route_link}" target="_blank" class="ballon__button">Как добраться</a>`;
                }

                if (data[i].url || data[i].route_link) {
                    buttons += `</div>`;
                }

                marks[data[i].key] = new ymaps.Placemark(
                    [parseFloat(data[i].coords[0]), parseFloat(data[i].coords[1])],
                    {
                        <?php /* hintContent: data[i].address, */ ?>
                        balloonContent: `
                            <div class="ballon">
                                <div class="ballon__row ballon__top">
                                    <div class="ballon__left">
                                        <div class="ballon__title">
                                            ${data[i].name || ''}
                                        </div>
                                        <div class="ballon__address">
                                            ${data[i].address || ''}
                                        </div>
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
                        iconImageHref: map_point_image,
                    }
                );
                collection.add(marks[data[i].key]);
            }
            
            myMap.geoObjects.add(collection);

            //myMap.setBounds(myMap.geoObjects.getBounds(), {});

            var eventType = ($(window).width() >= 1024) ? 'hover' : 'click';
            
            collection.events.add(eventType, function (e) {
                var target = e.get('target');
                target.balloon.open(1);
            });

            myMap.events.add('click', function() {
                myMap.balloon.close();
            });
            
            /* collection.events.add('click', function (e) {
                var target = e.get('target');
                panel.setContent(target.properties.get('balloonContent'));
                myMap.panTo(target.geometry.getCoordinates(), { useMapMargin: true });
            }); */

            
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
            console.log(Math.abs(newHeight - oldHeight) * -1);
            ballonBlock.css('transform','translateY('+(Math.abs(newHeight - oldHeight) * -1)+'px)')
        });
        
        $('#map-filter input, #map-filter select').on('change', function() {
            $('.point-info').css('display', 'none');
            $('.ofice-one').css('display', 'none');
            let works_on_weekends_input = $('#map-filter [name="works_on_weekends"]');
            // let office_input = $('#map-filter [name="office"]');
            // let point_input = $('#map-filter [name="point"]');
            let office_id_input = $('#map-filter [name="office_id"]');
            // let q_input = $('#map-filter [name="q"]');
        
            for (var i = 0; i < data.length; i++) {
                let visible = false;
                if (!works_on_weekends_input.is(':checked') || (works_on_weekends_input.is(':checked') && data[i].works_on_weekends == 'Y')) {
                    visible = true;
                } else {
                    visible = false;
                }
                
                let infomat_checked = $('input[name="infomat"]').is(':checked');
                let digital_office_checked = $('input[name="digital_office"]').is(':checked');
                
                if (visible && (infomat_checked || digital_office_checked)) {
                    let matches_filter = false;
                    
                    if (infomat_checked && (data[i].object_type == 'infomat' || data[i].object_type == 'office_infomat')) {
                        matches_filter = true;
                    }
                    
                    if (digital_office_checked && data[i].object_type == 'digital_office') {
                        matches_filter = true;
                    }
                    
                    if (matches_filter) {
                        visible = true;
                    } else {
                        visible = false;
                    }
                }
                
                if(visible && data[i].object_type != 'infomat'){
                    if($('input[name="more_time"]').is(':checked') || $('input[name="less_time"]').is(':checked')){
                        if($('input[name="more_time"]').is(':checked')){
                            if(data[i].queue_time >= 15){
                                visible = true;
                            } else {
                                visible = false;
                            }
                        }
                        if($('input[name="less_time"]').is(':checked')){
                            if(data[i].queue_time < 15 || data[i].queue_time == ''){
                                visible = true;
                            } else {
                                visible = false;
                            }
                        }
                    }
                }


                /* if (office_id_input.val() != '') {
                    if (office_id_input.val() != data[i].office_id) {
                        visible = false;
                    } else {
                        if (!works_on_weekends_input.is(':checked') || (works_on_weekends_input.is(':checked') && data[i].works_on_weekends == 'Y')) {
                            visible = true;
                        } else {
                            visible = false;
                        }
                    }
                } */
                
                /* if (
                        !works_on_weekends_input.is(':checked') 
                        || (works_on_weekends_input.is(':checked') && data[i].works_on_weekends == 'Y')
                ) {
                    if (office_input.is(':checked') && data[i].type == 'office') {
                        visible = true;
                    } else if (point_input.is(':checked') && data[i].type == 'point') {
                        visible = true;
                    } else {
                        visible = false;
                    }

                    if (office_id_input.val() != '') {
                        if (office_id_input.val() != data[i].office_id) {
                            visible = false;
                        } else {
                            visible = true;
                        }
                    }
                    
                    if (q_input.val() != '') {
                        if (!data[i].name.toLowerCase().includes(q_input.val().toLowerCase())) {
                            visible = false;
                        }
                    }
                    
                } else {
                    visible = false;
                } */

                if (visible) {
                    marks[data[i].key].options.set({
                        visible: true
                    });
                    //console.log(data[i].key);
                    $('.ofice-one[data-index="'+data[i].key+'"]').css('display', 'flex');
                } else {
                    marks[data[i].key].options.set({
                        visible: false
                    });
                }
            }
        });

        $('#map-filter input[type="text"]:not([name="metro"]), #map-filter select').on('change', function() {
            var $this = $(this);
            if ($this.val()) {
                let location = 'Москва ';
                if ($this.is('input')) location = location + $this.val();
                // if ($(this).is('select')) location = location + $(this).find('option:selected').text();

                if ($this.is('select')) {
                    for (var i = 0; i < data.length; i++) {
                        if ($this.val() == data[i].key) {
                            var coordinates = data[i].coords;
                        }
                    }
                }

                ymaps.ready(function() {
                    ymaps.geocode(location).then(function (res) {
                        if ($this.is('input')) {
                            myMap.setCenter(res.geoObjects.get(0).geometry.getCoordinates(), 12, { duration: 1000, checkZoomRange: true });
                        } else {
                            myMap.setCenter(coordinates, 12, { duration: 1000, checkZoomRange: true });
                        }
                    });
                });
                
                
            }
        });

        function debounce(callback, delay) {
            var timeout;
            return function() {
                clearTimeout( timeout );
                timeout = setTimeout( callback, delay );
            }
        }

        var myInput = document.querySelector("#map-filter input[name='metro']");

        myInput.addEventListener(
            "keyup", debounce(search, 1000)
        );

        function search() {
            var $this = $('#map-filter input[name="metro"]');
            let value = $this.val().trim();
            if (!value) {
                return;
            }
            let metro = 'Москва метро ' + value;
            ymaps.ready(function() {
                ymaps.geocode(metro).then(function (res) {
                        var cords = res.geoObjects.get(0).geometry.getCoordinates();

                        if(cords[0] !== 43.230726 && cords[1] !== 76.867608) {
                            myMap.setCenter(res.geoObjects.get(0).geometry.getCoordinates(), 12, {
                                duration: 1000,
                                checkZoomRange: true
                            });
                        }

                });
            });
        }
        
        /* $('#map-filter input[name="metro"]').on('keyup', function(e) {
            if (e.keyCode == 13) {
                let metro = 'Москва метро ' + $(this).val();
                ymaps.ready(function() {
                    ymaps.geocode(metro).then(function (res) {
                        myMap.setCenter(res.geoObjects.get(0).geometry.getCoordinates(), 13, { duration: 1000, checkZoomRange: true });
                    });
                });
            }
        }); */
        
        $('#map-filter .js-map-filter-reset').on('click', function(e) {
            e.preventDefault();
            $('#map-filter')[0].reset();
            $('#map-filter input:first').trigger('change');
            $('#map-filter input, #map-filter select').trigger('refresh');
	        $('.point-info').css('display', 'none');
        });
        
        $('#map-filter').on('submit', function(e) {
            e.preventDefault();
            // $('#map-filter input:first').trigger('change');
        });

        $('#map-filter .js-map-filter-submit').on('click', function(e) {
            e.preventDefault();
            $('#map-filter input:first').trigger('change');
        });
        
    });
</script>
<? endif; ?>

<? if ($arResult['sections']): ?>
<section class="ofice-list">
    <? foreach($arResult['sections'] as $arSection): ?>
    <div class="ofice-one" data-index="<?=$arSection['ID']?>">
        <div>
            <div class="ofice-name">
                <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="11" cy="11" r="8.5" stroke="#ff7800" />
                    <circle cx="11" cy="11" r="2" fill="#1B3F6E" />
                </svg>
                <span class="big-text" onclick="document.location.href='<?= $arSection['SECTION_PAGE_URL']; ?>'"><?= $arSection['NAME']; ?></span>
            </div>
            <div>
                <span class="ofice-link">
                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M11 3V19M11 19L17 13M11 19L5 13" stroke="#ff7800" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Адреса клиентских офисов
                </span>
            </div>
        </div>
        <div>
            <div class="ofice-address"><?= nl2br($arSection['UF_ADDRESS']); ?></div>
            <div class="ofice-time">
                <div><?= nl2br($arSection['UF_HOURS']); ?></div>
            </div>
        </div>
        <a href="<?= $arSection['SECTION_PAGE_URL']; ?>" class="max-link"></a>
    </div>
    <? endforeach; ?>
</section>
<? endif; ?>
