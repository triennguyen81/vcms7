$(document).ready(function() {
    if(page_title){
        $('.lv1 a:contains('+page_title+')').parent().addClass('active');
    }
    if(menu_title){
        $('.lv1 a:contains('+menu_title+')').parent().addClass('active');
    }
});