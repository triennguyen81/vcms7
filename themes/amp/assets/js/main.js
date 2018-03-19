

// ---------------- Check size web ----------------
(function($, viewport){
    $(document).ready(function(){
        // ---------------- Reload page change tablet,mobile size ----------------
        // Init var
        var oldWidthWindow = $(window).width();
        var changeWindowWidth = false;

        // Check resize width
        $(window).resize(function(){
            if($(window).width() != oldWidthWindow){
                changeWindowWidth = true;
                oldWidthWindow = $(window).width();
            }
        });

        // Run reload
        $(window).resize(
            viewport.changed(function(){
                if(changeWindowWidth == true){
                    // Reload page with tablet,mobile change vertical or horizontal
                    if( viewport.is('<=md') ) {
                        location.reload();
                    }
                }
            })
        );
        // ---------------- /END Reload page change tablet,mobile size ----------------
    });
})(jQuery, ResponsiveBootstrapToolkit);


$(document).ready(function(){
    // ---------------- Min menu page ----------------
    $('#min-menu-page li.have-child > a').click(function(){
        $(this).parent().find('ul:first').slideToggle(function(){
            if(!$(this).is(":hidden")){ // Open
                $(this).parent('.have-child').addClass('expand');
            }else{
                $(this).parent('.have-child').removeClass('expand');
            }
        });
        return false;
    });

    // ---------------- Filter ----------------
    $('#filter header .expand').click(function(){
        $('#filter main').slideToggle(300);
    });
});
var swiper = new Swiper('.swiper-container', {
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev'
    },
    paginationClickable: '.swiper-pagination',
    spaceBetween: 30,
    effect: 'fade',
    autoplay: {
        delay: 4000
    },
    autoplayDisableOnInteraction: true,
    loop: true,
    preventClicks: false,
    preventClicksPropagation: false
});

$(".list-product").owlCarousel({
    items: 4,
    navigation: true,
    pagination : false,
    autoplay: 4000,
    slideSpeed : 300,
    paginationSpeed : 2000,
    itemsCustom : [
    [0, 1],
    [450, 2],
    [600, 2],
    [700, 3],
    [1000, 4],
    [1100, 4],
      ],
});
$("#owl-list-news-concern").owlCarousel({
    items: 3,
    navigation: true,
    pagination : false,
    autoplay: 4000,
    slideSpeed : 300,
    paginationSpeed : 2000,
    itemsCustom : [
    [0, 1],
    [450, 2],
    [600, 2],
    [700, 3],
    [1000, 3],
    [1100, 4],
      ],
});
$("#owl-list-news-home").owlCarousel({
    items: 3,
    navigation: true,
    pagination : false,
    autoplay: 4000,
    slideSpeed : 300,
    paginationSpeed : 2000,
    itemsCustom : [
    [0, 1],
    [450, 2],
    [600, 2],
    [700, 3],
    [1000, 4],
    [1100, 4],
      ],
});
