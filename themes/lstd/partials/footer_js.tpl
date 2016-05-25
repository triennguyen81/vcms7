<script src="{{ PUBLIC_ASSETS_URL }}js/inc/jquery.bxslider.js" type="text/javascript"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/lstd.slider.setting.js" type="text/javascript"></script>
<script src="http://maps.google.com/maps/api/js?sensor=false" type="text/javascript"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/main.js" type="text/javascript"></script>
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}x-editable/dist/bootstrap3-editable/css/bootstrap-editable.css">
{% if SESSION.get('admin_mode') == 'language' %}{% include 'partials/editable.tpl' %}{% endif %}
