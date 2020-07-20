{% extends 'layout.tpl' %}
{% block custom_css %}
<!-- Bootstrap-Iconpicker -->
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/css/bootstrap-iconpicker.min.css"/>
<style>
.menu-icon { text-align: center; display: inline-block; width: 32px; height: 32px; line-height: 32px; border: 1px solid #ddd; background: #f4f4f4; color: #444; border-radius: 3px; }
</style>
{% endblock %}
{% block header %}{% lang adminmenu_index_header = 'Quản lý menu admin' %} {% endblock %}
{% block body %}
{% if ADMIN.hasPermission('adminmenu/index') %}
<div class="col-md-4">
    {% include 'Adminmenu/form.tpl' %}
</div>
{% endif %}
<div class="col-md-8">
    {% include 'Adminmenu/list.tpl' %}
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/editable.tpl' %}
{% include 'partials/modal.confirm.tpl' %}
<!-- Bootstrap-Iconpicker Iconset All -->
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/js/bootstrap-iconpicker-iconset-all.min.js"></script>
<!-- Bootstrap-Iconpicker -->
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/js/bootstrap-iconpicker.min.js"></script>
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script>
$vsAdmin.initCheckAll();
$(document).ready(function(){
$("#sticker").sticky({ topSpacing: 60, zIndex: 999});
});
$('#icon').iconpicker('setIcon', '{{ adminmenu.getIcon }}');
$("#frm").validate({
    rules: {
        title: {
            required: true
        },
    },
    messages: {
        title: {
            required: "{% lang noedit adminmenu_required_title = 'Bạn chưa nhập vào tiêu đề ' %}",
        },
    }
});
</script>
{% endblock %}
