$(document).ready(function(){
    /* ---------------- Vertical slick  ---------------- */
    $('#vert').slick({
        vertical: true,
        slidesToShow: 6,
        slidesToScroll: 1,
        autoplay: true,
    });
    
    $('#category_intro_control .view_type').click(function(){
    	if ($(this).hasClass('show_content')) {
    		$(this).removeClass('show_content');
    		$(this).html('Xem tất cả nội dung <i class="fa fa-plus-square"></i>');
    		$('#category_intro').css('height', '');    		
    	} else {
    		$(this).addClass('show_content');
    		$(this).html('Thu gọn nội dung <i class="fa fa-minus-square"></i>');
    		$('#category_intro').css('height', 'auto');
    	}
    });
});
