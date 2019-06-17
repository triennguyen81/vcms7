{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/timepicker/bootstrap-timepicker.min.css">
{% endblock %}
{% block header %}
    {{ LANG.t(REQUEST.vs(0) ~ '_header', 'Quản lý Nhân Sự') }}
{% endblock %}
{% block body %}
<div class="col-md-12">
    <!-- Default box -->
    <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}{% if not edit %}new{%else%}edit{% endif %}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" method="post" enctype="multipart/form-data">
    <div class="box">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not edit %}{% lang contact_create_title = 'Tạo Nhân Viên Hỗ Trợ Mới' %}
                {% else %}{% lang contact_edit_title = 'Chỉnh sửa Nhân Sự: ' %} <b>{{ data.getName }}</b>{% endif %}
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
                        <a id="tab-article-info" href="#article-info" data-toggle="tab">{% lang article_tab_detail = 'Nội dung chính' %}</a>
                    </li>
                    {% if SETTING.s(REQUEST.vs(0) ~ '_show_image_by_tab', 0) and SETTING.s(REQUEST.vs(0) ~ '_show_image', 1) %}
                    <li>
                        <a id="tab-article-images" href="#article-images" data-toggle="tab">{% lang article_tab_image = 'Hình ảnh' %}</a>
                    </li>
                    {% endif %}
                    {% if SETTING.s(REQUEST.vs(0) ~ '_show_docs_by_tab', 0) and SETTING.s(REQUEST.vs(0) ~ '_show_doc', 1) %}
                    <li>
                        <a id="tab-article-images" href="#article-documents" data-toggle="tab">{% lang article_tab_doc = 'Tài liệu' %}</a>
                    </li>
                    {% endif %}
                    {% if SETTING.s(REQUEST.vs(0) ~ '_allow_select_attribute', 0) %}
                    <li>
                        <a id="tab-article-attributes" href="#article-attributes" data-toggle="tab">{% lang article_tab_attribute = 'Thuộc tính' %}</a>
                    </li>
                    {% endif %}
                    {% if SETTING.s(REQUEST.vs(0) ~ '_has_related_article',0) %}
                    <li>
                        <a id="tab-article-related" href="#article-related" data-toggle="tab">{% lang article_tab_realted = 'Bài viết liên quan' %}</a>
                    </li>
                    {% endif %}
                    {% if SETTING.s(REQUEST.vs(0)~'_has_related_product',0) %}
                    <li>
                        <a id="tab-article-products" href="#article-products" data-toggle="tab">{% lang article_tab_product = 'Sản phẩm liên quan' %}</a>
                    </li>
                    {% endif %}
                </ul>
                <div class="tab-content">
                    {% include 'Contact/form.tab.info.tpl' %}
                </div>
            </div>
        </div><!-- /.box-body -->
        {% if data.getId %}<input type="hidden" id="id" name="id" value="{{ data.getId }}" />{% endif %}
        {% if categoryData.getId %}<input type="hidden" id="category_data_id" name="category_data_id" value="{{ categoryData.getId }}" />{% endif %}
    </div><!-- /.box -->
    </form>
</div>
{% endblock %}
{% block custom_js %}
{% include 'Article/form.js.tpl' %}
{% endblock %}
