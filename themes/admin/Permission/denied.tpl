{% extends 'layout.tpl' %}
{% block header %}{% lang permission_denied_header = 'Lỗi truy cập hệ thống chức năng' %}{% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="callout callout-danger">
        <h4>{% lang permission_denied = 'Bạn không có quyền truy cập!' %}</h4>
        <p>{% lang permission_denied_message = 'Vui lòng liên hệ với người quản trị hệ thống để có thể truy cập vào chức năng này.' %}
    </div>
</div>
{% endblock %}
