{% extends 'layout.tpl' %}
{% block content_header %}{{ MENU.module }}{% endblock %}
{% block body %}
<div class="box">
    <div class="box-body" id="accordion">
        <form id="frm" name="frm" action="{{ INSTALL_URL }}module" method="post">
            Chọn module để cài đặt cùng với quá trình cài đặt VCMS. Tất cả core modules đều bắt buộc phải cài đặt.
            Các plugins, extends modules cần phải có installer mới có thể chọn và cài đặt.<br /><br />
            <div class="panel box box-success">
                <div class="box-header with-border">
                    <h4 class="box-title">
                        <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
                            MODULE HỆ THỐNG
                        </a>
                    </h4>
                </div>
                <div id="collapseOne" class="panel-collapse collapse">
                    <div class="box-body">
                        {% for module in modules['core'] %}
                        <div class="form-group module-sep">
                        <label><input disabled type="checkbox" name="modules[]" value="{{ module.getClass }}" class="minimal"{% if module.isCore %} checked{% endif %} /> {{ module.getTitle }}</label>
                        <p class="module-desc help-block">{{ module.getDescription }}</p>
                        </div>
                        {% endfor %}
                    </div>
                </div>
            </div>
            <div class="panel box box-info">
                <div class="box-header with-border">
                    <h4 class="box-title">
                        <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">
                            MODULE MỞ RỘNG
                        </a>
                    </h4>
                </div>
                <div id="collapseTwo" class="panel-collapse collapse in">
                    <div class="box-body">
                            {% for module in modules['extend'] %}
                            <div class="form-group module-sep">
                            <label><input type="checkbox" name="modules[]" value="{{ module.getClass }}" class="minimal"{% if module.isCore %} checked{% endif %} /> {{ module.getTitle }}</label>
                            <p class="module-desc help-block">{{ module.getDescription }}</p>
                            </div>
                            {% endfor %}
                    </div>
                </div>
            </div>
            <div class="row">
                <!-- /.col -->
                <div class="col-xs-12">
                    <button type="submit" class="btn btn-primary btn-block btn-flat"{% if not nextstep %} disabled{% endif %}>Tiếp tục &gt;&gt;</button>
                </div>
                <!-- /.col -->
            </div>
        </form>
    </div>
</div>
{% endblock %}
