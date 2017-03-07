{% extends 'layout.tpl' %}
{% block custom_css %}
<!-- Bootstrap-Iconpicker -->
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/css/bootstrap-iconpicker.min.css"/>
{% endblock %}
{% block header %}{% lang adminmenu_index_header = "Quản lý menu admin" %} {% endblock %}
{% block body %}
    {% include 'Adminmenu/form.tpl' %}
    {% include 'Adminmenu/list.tpl' %}
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
<!-- Bootstrap-Iconpicker Iconset for Font Awesome -->
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/js/iconset/iconset-fontawesome-4.2.0.min.js"></script>
<!-- Bootstrap-Iconpicker -->
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/js/bootstrap-iconpicker.min.js"></script>
<script type="text/javascript">
checkAll();

$('#admin_menus_icon').iconpicker('setIcon', '{{ menudata.admin_menus_icon }}');
</script>
{% include 'partials/setStatus.tpl' %}
{% endblock %}
