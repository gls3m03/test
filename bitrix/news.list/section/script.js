$(function() {
    $('.shedule_small').on('click', function() {
        $('.shedule_big').stop().fadeToggle();
    });
    $('.shedule_small').on('mouseenter', function() {
        $(this).parent().css('transform', 'scale(1.035)');
    });
    $('.shedule_small').on('mouseleave', function() {
        $(this).parent().css('transform', 'scale(1)');
    });

    $('.shedule_big').on('click', function() {
        $('.shedule_big').fadeOut();
    });
});