$(document).ready(function(){
    $("#btmmenu").click(function(){
        $("#mmenu").slideToggle("slow");
    });

    $('.cate1 .active').parent().next().show();

    $('.detailproduct_title').click(function(){
        $(this).next().slideToggle("slow");
        /*if ($(this).next().is(":visible")) {
            $(this).next().hide();
        } else {
            $(this).next().show();
        }*/
    });

    /* ---------------- Tooltip  ---------------- */
    $( ".tip" ).tooltip({
        items: "[zoom-image]",
        content: function() {
            var imgUrl = $(this).attr('zoom-image');

            //alert(imgUrl);
            var code = '<img class="img-responsive" src="' + imgUrl + '" alt=""/>';
            return code;
        }
    });
});

 
$('.cate1>h3>a').click(function(){
    if(!$(this).hasClass('active')){
        $('.cate2').slideUp('slow');
        $(this).parent().parent().find('.cate2').slideDown('slow');
        $('.cate1>h3>a').removeClass('active');
        $(this).addClass('active');
         return false;
    }

});
