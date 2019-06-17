{% set categoryPrefix = 'articles_' %}
{% set data = article %}
{% include 'Category/checklist.js.tpl' %}
{% include 'File/Input/container.js.tpl' %}
<script src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script src="{{ VENDOR_THEME_URL }}bootstrap-number-input/bootstrap-number-input.js"></script>
<!-- jQuery.filer -->
<script src="{{ VENDOR_THEME_URL }}TypeWatch/jquery.typewatch.js"></script>
<script>
// If user manual input, then don't trigger auto input anymore
var $isSlugModified = false;
$('.doctor-return-slug').blur(function(){
	$isSlugModified = true;
});

$('.doctor-input-slug').typeWatch({
	wait: 1000,
	captureLength: 2,
	callback: function(value) {
        if($isSlugModified) return;

    	var $slug = $('#first-name').val()+' '+$('#last-name').val();
        $vsAdmin.get('{{ MODULE_URL }}doSlug', {
            data: { slug: $slug },
            success: function($response) {
                $('.doctor-return-slug').val($response);
            }
        });
	}
});

$(document).ready(function(){
    $('#order').bootstrapNumber();
    $("#sticker").sticky({topSpacing: 60, zIndex: 999});
});
</script>
{% include 'partials/date.picker.tpl' %}
{% include 'partials/time.picker.tpl' %}
{% if not doctor.getId %}
{% include 'partials/slug.tpl' %}
{% endif %}
{% if SETTING.s('seo_enable_hreflang', 0) %}
{% include 'Article/form.js.hreflang.tpl' %}
{% endif %}
