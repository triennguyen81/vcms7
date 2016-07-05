{% extends 'layout.tpl' %}
{% block content_header %}{{ MENU.complete }}{% endblock %}
{% block body %}
<div class="callout callout-success">
    <h4>Chúc mừng bạn, quá trình cài đặt VCMS <small>(version {{ VERSION }})</small> đã thành công!</h4>
    <p>Để bắt đầu quá trình khởi tạo website của bạn, hãy <a href="{{ admin_url }}">ĐĂNG NHẬP</a> hệ thống quản trị và bắt đầu tạo nội dung cho website.</p>
</div>{% endblock %}
