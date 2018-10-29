{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/timepicker/bootstrap-timepicker.min.css">
{% endblock %}
{% block header %}
    {{ LANG.t(REQUEST.vs(0) ~ '_header', 'Quản lý Bài giảng') }}
{% endblock %}
{% block body %}
<div class="col-md-12">
    <!-- Default box -->
    <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}save{{ lesson.getId?'/'~lesson.getId:'' }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" method="post" enctype="multipart/form-data">
    <div class="box">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not edit %}{% lang elearning_create_lesson_title = 'Tạo Bài giảng mới' %}
                {% else %}{% lang elearning_edit_lesson_title = 'Chỉnh sửa Bài giảng: ' %} <b>{{ lesson.getTitle }}</b>{% endif %}
            </h3>
            <div id="sticker" class="pull-right">
                <div class="pull-right btn-group">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                    <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'"><i class="fa fa-reply"></i> {% lang global_cancel = 'Bỏ qua' %}</button>
                </div>
            </div>
        </div><!-- .box-header -->
        <div class="box-body">
            <div class="nav-tabs-custom">
                <ul class="nav nav-tabs">
                    <li class="active">
                        <a id="tab-article-info" href="#article-info" data-toggle="tab">{% lang elearning_tab_detail = 'Nội dung chính' %}</a>
                    </li>
                    {% if SETTING.s(REQUEST.vs(0) ~ '_allow_select_attribute', 0) %}
                    <li>
                        <a id="tab-article-attributes" href="#article-attributes" data-toggle="tab">{% lang elearning_tab_attribute = 'Thuộc tính' %}</a>
                    </li>
                    {% endif %}
                    {% if SETTING.s(REQUEST.vs(0) ~ '_has_related_exercises',0) %}
                    <li>
                        <a id="tab-article-related" href="#article-related" data-toggle="tab">{% lang elearning_exercises_tab_realted = 'Bài tập liên quan' %}</a>
                    </li>
                    {% endif %}
                </ul>
                <div class="tab-content">
                    {% include 'Elearning/form.tab.info.tpl' %}
                    {% include 'Article/form.tab.attribute.tpl' %}
                    {% include 'Elearning/form.tab.related.tpl' %}
                </div>
            </div>
        </div><!-- /.box-body -->
    </div><!-- /.box -->
    </form>
</div>
{% endblock %}
{% block custom_js %}
{% include 'Elearning/form.js.tpl' %}
{% include 'Elearning/class.form.js.tpl' %}
{% endblock %}
