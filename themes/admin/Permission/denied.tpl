{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('permission_denied_header',"Lỗi truy cập hệ thống chức năng") }}{% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="callout callout-danger">
        <h4>{{ LANG.t('permission_denied',"Bạn không có quyền truy cập!") }}</h4>
        <p>{{ LANG.t('permission_denied_message',"Vui lòng liện hệ với người quản trị hệ thống được có thể truy cập vào chức năng này.") }}
    </div>
</div>
{% endblock %}
