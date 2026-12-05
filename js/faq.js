$(document).ready(function () {

    $('.faq-question').click(function () {
        $(this).toggleClass('collapsed');
        $(this).closest('.accordion-item').find('.faq-answer').slideToggle();
    });

});