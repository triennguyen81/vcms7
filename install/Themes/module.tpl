{% extends 'layout.tpl' %}
{% block content_header %}{{ MENU.module }}{% endblock %}
{% block body %}
<form id="frm" name="frm" action="{{ INSTALL_URL }}module" method="post">
    <p class="help-block">Chọn module để cài đặt cùng với quá trình cài đặt VCMS. Tất cả core modules đều bắt buộc phải cài đặt. Các plugins, extends modules cần phải có installer mới có thể chọn và cài đặt.</p>
    {% for module in modules %}
    <div class="form-group module-sep">
    <label><input type="checkbox" name="modules[]" value="{{ module.getClass }}" class="minimal"{% if module.isCore %} checked{% endif %} /> {{ module.getTitle }}</label>
    <p class="module-desc help-block">{{ module.getDescription }}</p>
    </div>
    {% endfor %}
    <div class="row">
        <!-- /.col -->
        <div class="col-xs-12">
            <button type="submit" class="btn btn-primary btn-block btn-flat"{% if not nextstep %} disabled{% endif %}>Tiếp tục &gt;&gt;</button>
        </div>
        <!-- /.col -->
    </div>
</form>
{% endblock %}
