<!-- jQuery.filer -->
<script src="{{ VENDOR_THEME_URL }}TypeWatch/jquery.typewatch.js"></script>
<script type="text/javascript">
	function doSlug(){
		var slug = $(".inputSlug").val();
		$.get('{{ MODULE_URL }}doSlug', {slug: slug})
			.done(function(data, textStatus, xhr) {
			$(".returnSlug").val(data);
			//console.log(data);
		});
	}
	$(".inputSlug").on("click paste blur", function() {
		doSlug();
    });
	$('.inputSlug').typeWatch({
		wait: 1000,
		captureLength: 2,
		callback: function(value) {
			doSlug();
		}
	});
</script>