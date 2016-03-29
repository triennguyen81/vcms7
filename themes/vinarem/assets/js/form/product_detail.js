$(document).ready(function() {
	if(page_title){
		$('.ulmenu a:contains('+page_title+')').addClass('active');
	}
    if(menu_title){
    	$('.ulmenu a:contains('+menu_title+')').addClass('active');
    }
});