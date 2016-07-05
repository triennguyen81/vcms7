<script type="text/javascript">
$(document).ready(function(){
	$('#cate-left > ul.lv1 > li.active > ul').show();
	$('#cate-left > ul.lv1 > li').each(function(index){
        if ($(this).find('.active').length) {
            $(this).find('ul').show();
        }
    });

	$('#cate-left > ul.lv1 > li > a').click(function(){
	    if($(this).parent().find('ul').is(':hidden')){
	    	$('#cate-left .lv2').slideUp('slow');
	        $(this).parent().find('ul').slideDown('slow');
	        return false;
	    }
	});

	$('#viewmore').click(function(){
		if(!$(this).hasClass('active')){
			$(this).addClass("active");
			$(this).html("Thu gọn nội dung <i class='fa fa-minus-square'></i>");
			$(".block > .editor").css("height", "auto");
		}else{
			$(this).removeClass("active");
			$(this).html("Xem tất cả nội dung <i class='fa fa-plus-square'></i>");
			$(".block > .editor").css("height", "100px");
		}
	});
});
</script>