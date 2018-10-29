{% extends "layout.tpl" %}
{% block header %}
    {{ LANG.t(REQUEST.vs(0) ~ '_index_header',"Banner") }}
{% endblock %}
{% block body %}
<div class="col-md-12">
    <hasperm>
    <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}save/{{ banner.getId }}" method="post" enctype="multipart/form-data">
    <div class="box">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not edit %}
                    {{ LANG.t(REQUEST.vs(0) ~  '_create_title', 'Tạo Banner mới') }}
                {% else %}
                    {{ LANG.t(REQUEST.vs(0) ~ '_edit_title', 'Chỉnh sửa Banner: ') }} <b>{{ banner.getTitle }}</b>
                {% endif %}
            </h3>
            <div id="sticker" class="pull-right">
                <div class="pull-right btn-group">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                    <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'"><i class="fa fa-reply"></i> {% lang global_cancel = 'Bỏ qua' %}</button>
                </div>
            </div>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-4 form-group">
                    <label for="banners_title">{% lang banner_title = 'Tiêu đề' %} <small class="label bg-red">{% lang banner_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="form-control inputSlug" id="banners_title" name="title" placeholder="" value="{{ banner.getTitle }}">
                </div>
                <div class="col-md-4 form-group">
                    <div class="row">
                        <div class="col-md-6">
                            <label>{% lang banner_width = 'Chiều rộng' %}</label>
                            <div class="input-group">
                                <input value="{{ banner.getWidth }}" name="width" type="number" class="form-control" />
                                <span class="input-group-addon">px</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label>{% lang banner_height = 'Chiều cao' %}</label>
                            <div class="input-group">
                                <input value="{{ banner.getHeight }}" name="height" type="number" class="form-control" />
                                <span class="input-group-addon">px</span>
                            </div>
                        </div>
                    </div>
                    <p class="help-block">{% lang banner_size_help = 'Để trống nếu muốn để kích thước mặc định.' %}</p>
                </div>
                {% if ADMIN.isRoot %}
                    <div class="col-md-4 form-group">
                        <label for="banners_key">{% lang banner_key = 'Khoá' %}</label>
                        <input type="text" class="form-control" id="banners_key" name="key" value="{{ banner.getKey }}">
                        <p class="help-block">{% lang banner_key_help = 'Lưu ý: Tính năng này chỉ dành cho Root Admin của VCMS để thiết kế thuộc tính.' %}
                    </div>
                {% endif %}
                <div class="col-md-4 form-group">
                    <label>{% lang global_status = 'Trạng thái' %}</label>
                    <div class="radio">
                        <label class="no-padding">
                            <input type="radio" name="status" value="1"{{ banner.getStatus or data is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = 'Kích hoạt' %}
                        </label>
                    </div>
                    <div class="radio">
                        <label class="no-padding">
                            <input type="radio" name="status" value="0"{{ data is defined and banner.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = 'Vô hiệu hóa' %}
                        </label>
                    </div>
                </div>
            </div>
            {% fileinput REQUEST.vs(0) = banner.getId group = 'image' key = banner.getKey %}
        </div><!-- /.box-body -->
        <div class="box-footer"></div><!-- /.box-footer-->
    </div><!-- /.box -->
    </form>
    </hasperm>
</div>

{% endblock %}
{% block custom_js %}
{% include 'File/Input/container.js.tpl' %}
{% include 'partials/date.picker.tpl' %}
{% include 'partials/stick_button_save.js.tpl' %}
{% endblock %}
