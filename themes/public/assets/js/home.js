// ---------------- Check size web ---------------- 
(function($, viewport){
    $(document).ready(function(){
        if( viewport.is(">sm") ){
            // -------- Equal height slider and menu max cate -------- 
            equalSliderSize();
            $(window).resize(function() {
                //alert('s');
                equalSliderSize();
            });
        }
    });
})(jQuery, ResponsiveBootstrapToolkit);


$(document).ready(function(){
    // ---------------- Slider ----------------
    // -------- Init slider -------- 
    $('#slider').slippry({
        // general elements & wrapper
        slippryWrapper: '<div class="sy-box" id="wrap-slider" />', // wrapper to wrap everything, including pager
        elements: 'article', // elments cointaining slide content
        speed:500,

        // options
        adaptiveHeight: false, // height of the sliders adapts to current 
        captions: false,

        // pager
        pager: false,
        pagerClass: 'slide-pager',

        // transitions
        transition: 'fade', // fade, horizontal, kenburns, false
        speed: 1200,
        pause: 6000,

        // Control
        controlClass: 'control',
        prevText: '<i class="fa fa-angle-left"></i>',
        nextText: '<i class="fa fa-angle-right"></i>',

        // slideshow
        autoDirection: 'next',
    });

    // ---------------- Fix height product item ---------------- 
    // Limit text
    $('.product-item .desc').succinct({
        size: 120,
    });
    // Balance height
    balanceHeight('.product-item .info .desc');
});

function equalSliderSize(){
    var cateHeight = $('#max-menu-cate').height() - 3;
    $('#slider article').css({
        'height':cateHeight,
    });
}

$(window).load(function(){

});


