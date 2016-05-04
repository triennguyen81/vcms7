<script type="text/javascript">
$(document).ready(function(){
	$('#cate-left > ul.lv1 >li > a').click(function(){
	    if(!$(this).hasClass('active')){
	        $(this).parent().parent().find('ul.lv2').slideUp('slow');
	        $(this).next().slideDown('slow');
	        $(this).parent().parent().find('a').removeClass('active');
	        $(this).addClass('active');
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