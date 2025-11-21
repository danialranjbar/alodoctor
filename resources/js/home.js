$(document).ready(function(){
    $(".owl-carousel").owlCarousel({
        loop: true,
        margin:20,
        nav:true,
        responsive:{
            0:{
                items:1
            },
            600:{
                items:3
            },
            1000:{
                items:4
            }
        }
    });
});

/**** MENU ****/
$('.category_items_link').on('click',function (e){
    e.stopPropagation();
    $('.category_items_wrapper').toggleClass('max-height-zero');
    $('.category_items_link').find('i').toggleClass('fa-chevron-up fa-chevron-down');
})

/***** Header *****/

$('.header_login').on('mouseover',function(){
    $(this).find('.fa.fa-chevron-down').toggleClass('fa-chevron-down fa-chevron-up')
})
$('.header_login').on('mouseleave',function(){
    $(this).removeClass('border-color-primary');
    $(this).find('.fa.fa-chevron-up').toggleClass('fa-chevron-down fa-chevron-up')
})

