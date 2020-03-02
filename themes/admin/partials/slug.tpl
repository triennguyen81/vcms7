<!-- jQuery.filer -->
<script src="{{ VENDOR_THEME_URL }}TypeWatch/jquery.typewatch.js"></script>
<script>
function doSlug(){
	if($isSlugModified) return;

	var $slug = '';
	$('.inputSlug').each(function($index, $input) {
		$slug = $slug + ' ' + $($input).val();
	});

	$.get('{{ MODULE_URL }}doSlug', {slug: $slug})
		.done(function(data, textStatus, xhr) {
		$('.returnSlug').val(data);
	});
}
$('.inputSlug').on('click paste blur', function() {
	doSlug();
});
// If user manual input, then don't trigger auto input anymore
var $isSlugModified = false;
$('.returnSlug').blur(function(){
	$isSlugModified = true;
});
$('.inputSlug').typeWatch({
	wait: 1000,
	captureLength: 2,
	callback: function(value) {
		doSlug();
	}
});
</script>
