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
});
</script>