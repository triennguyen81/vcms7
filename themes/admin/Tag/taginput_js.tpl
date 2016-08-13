<script type="text/javascript">
$(document).ready(function(){
	$(".input-tags").select2({
		tags: true
	});

	$('.tagElement').click(function() {
	    var value = $.trim($('.tagInput').val());
	    if(value == '') value = $(this).html();
	    else value = value + ", " + $(this).html();
	    $('.tagInput').val(value);
	});
});
</script>
