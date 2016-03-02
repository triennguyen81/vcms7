jQuery(function ($) {
    $(document).ready(function(){
        $('td.more .toggle').click(function(){
            $(this).parents('.lv1').next('.lv2').find('> td').toggle();
        });
    });
});