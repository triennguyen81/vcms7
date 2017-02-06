{% if SETTING.s(REQUEST.vs(0) ~ '_class_allow_select_attribute', 1) %}
    {% include 'Attribute/form.input.js.tpl' %}
{% endif %}

{% include 'partials/filer.tpl' %}
<script src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js" type="text/javascript"></script>
<script type="text/javascript">
$(document).ready(function(){
    $("#sticker").sticky({topSpacing: 60, zIndex: 999});
});
</script>
{% include 'partials/date.picker.tpl' %}
{% include 'partials/time.picker.tpl' %}
