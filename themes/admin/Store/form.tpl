{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/timepicker/bootstrap-timepicker.min.css">
<style type="text/css">
    .sticky-wrapper{
        width: 113px
    }
</style>
{% endblock %}
{% block header %}
    {{ LANG.t(REQUEST.vs(0) ~ '_header', 'Quản lý Bài viết') }}
{% endblock %}
{% block body %}
<section class="content">
<div class="col-md-12">
   
    <!-- Default box -->
     <div class="box-body">
    <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}{% if not edit %}new{%else%}edit{% endif %}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" method="post" enctype="multipart/form-data">
         <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not edit %}{% lang store_create_title = 'Tạo cửa hàng mới' %}
                {% else %}{% lang store_edit_title = 'Chỉnh sửa cửa hàng: ' %} <b>{{ data.getTitle }}</b>{% endif %}
            </h3>

            <div id="sticker" class="btn-group pull-right">
                <button type="submit" class="btn btn-primary">{% lang store_save = 'Lưu' %}</button>
                <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'">{% lang store_cancel = 'Bỏ qua' %}</button>
            </div>
        </div><!-- .box-header -->
        <div class="box">
            {% if edit %} <input type="hidden" name="id" value="{{data.getId}}"> {% endif %}
            <div class="col-md-6">
                <div class="form-group">
                    <label>{% lang store_name_input='Tên cửa hàng' %}</label>
                    <input class="form-control" type="text" name="stores_name" value="{{data.getName}}">
                </div>
                <div class="form-group">
                    <label>{% lang store_phone_input='Số điện thoại' %}</label>
                    <input class="form-control" type="text" name="stores_phone" value="{{data.getPhone}}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>{% lang store_address_input='Địa chỉ' %}</label>
                    <input class="form-control" type="text" name="stores_address" value="{{data.getAddress}}">
                </div>                
            </div>
        </div><!-- /.box -->
    </form>
    </div>
</div>
</section>
{% endblock %}
{% block custom_js %}

{% include 'partials/date.picker.tpl' %}
{% include 'partials/time.picker.tpl' %}
{% if not edit %}
{% include 'partials/slug.tpl' %}
{% endif %}
{% endblock %}
