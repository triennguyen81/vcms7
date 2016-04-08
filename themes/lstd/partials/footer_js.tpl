<script src="{{ PUBLIC_ASSETS_URL }}js/inc/jquery.bxslider.js"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/lstd.slider.setting.js"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/main.js"></script>
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}x-editable/dist/bootstrap3-editable/css/bootstrap-editable.css">
{% if SESSION.get('admin_mode') == 'language' %}{% include 'partials/editable.tpl' %}{% endif %}
