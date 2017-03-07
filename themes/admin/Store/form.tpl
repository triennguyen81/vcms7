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
    {{ LANG.t(REQUEST.vs(0) ~ '_header', 'Quản lý cửa hàng') }}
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
                    {% if not edit %}{% lang store_create_title = 'Tạo cửa hàng mới' %}
                    {% else %}{% lang store_edit_title = 'Chỉnh sửa cửa hàng: ' %} <b>{{ data.getTitle }}</b>{% endif %}
                </h3>

                <div id="sticker" class="btn-group pull-right">
                    <button type="submit" class="btn btn-primary">{% lang store_save = 'Lưu' %}</button>
                    <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'">{% lang store_cancel = 'Bỏ qua' %}</button>
                </div>
            </div><!-- .box-header -->
        <div class="box-body">
            {% if edit %} <input type="hidden" name="id" value="{{data.getId}}"> {% endif %}
            <div class="row">
                <div class="form-group col-md-6">
                    <label>{% lang store_name_input='Tên cửa hàng' %}</label>
                    <input class="form-control" type="text" name="stores_name" value="{{data.getName}}">
                </div>
                <div class="form-group col-md-6">
                    <label>{% lang store_phone_input='Số điện thoại' %}</label>
                    <input class="form-control" type="text" name="stores_phone" value="{{data.getPhone}}">
                </div>
            </div>
            <div class="row">
                <div class="form-group col-md-6">
                    <label>{% lang store_address_input='Địa chỉ' %}</label>
                    <input class="form-control" type="text" name="stores_address" value="{{data.getAddress}}">
                </div>
                <div class="form-group col-md-6">
                    <label>{% lang store_description_input='Mô tả' %}</label>
                    <textarea rows="3" class="form-control" id="description" name="stores_description" placeholder="">{{data.getDescription}}</textarea>
                </div>                 
            </div>
            <div class="row">
                <div class="form-group col-md-4">
                    <label>{% lang store_manager_input='User Manager' %}</label>
                    <select id="stores_manager_id" name="stores_manager_id" class="form-control">
                        <option value="">Select user manager</option>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>{% lang store_cashier_input='User Cashier' %}</label>
                    <select id="stores_casher_id" name="stores_casher_id" class="form-control">
                        <option value="">Select user cashier</option>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>{% lang store_staff_input='User Staff' %}</label>
                    <select id="stores_staff_id" name="stores_staff_id" class="form-control">
                        <option value="">Select user staff</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="form-group col-md-3">
                    <label>{% lang store_monday_input='Monday' %}</label>
                    <input type="text" class="form-control vsnumber" id="stores_monday" name="stores_monday" placeholder="" value="{{data.getMonday}}" style="text-align: right;">
                </div>
                <div class="form-group col-md-3">
                    <label>{% lang store_tuesday_input='Tuesday' %}</label>
                    <input type="text" class="form-control vsnumber" id="stores_tuesday" name="stores_tuesday" placeholder="" value="{{data.getTuesday}}" style="text-align: right;">
                </div>
                <div class="form-group col-md-3">
                    <label>{% lang store_wednesday_input='Wednesday' %}</label>
                    <input type="text" class="form-control vsnumber" id="stores_wednesday" name="stores_wednesday" placeholder="" value="{{data.getWednesday}}" style="text-align: right;">
                </div>
                <div class="form-group col-md-3">
                    <label>{% lang store_thursday_input='Thursday' %}</label>
                    <input type="text" class="form-control vsnumber" id="stores_thursday" name="stores_thursday" placeholder="" value="{{data.getThursday}}" style="text-align: right;">
                </div>
            </div>
            <div class="row">
                <div class="form-group col-md-3">
                    <label>{% lang store_friday_input='Friday' %}</label>
                    <input type="text" class="form-control vsnumber" id="stores_friday" name="stores_friday" placeholder="" value="" style="text-align: right;">
                </div>
                <div class="form-group col-md-3">
                    <label>{% lang store_saturday_input='Saturday' %}</label>
                    <input type="text" class="form-control vsnumber" id="stores_saturday" name="stores_saturday" placeholder="" value="{{data.getSaturday}}" style="text-align: right;">
                </div>
                <div class="form-group col-md-3">
                    <label>{% lang store_sunday_input='Sunday' %}</label>
                    <input type="text" class="form-control vsnumber" id="stores_sunday" name="stores_sunday" placeholder="" value="{{data.getSunday}}" style="text-align: right;">
                </div>
                
            </div>
            <div class="row">
                <div class="form-group col-md-12">
                <label>{% lang store_image_input='Hình ảnh cửa hàng' %}</label>
                {% if SETTING.s(REQUEST.vs(0) ~ '_show_image', 1) %}
                    {% include 'File/data.tpl' %}
                {% endif %}
                </div>
            </div>
        </div><!-- /.box -->
    </form>
</div>

{% endblock %}
{% block custom_js %}

{% include 'partials/filer.tpl' %}
{% include 'partials/date.picker.tpl' %}
{% include 'partials/time.picker.tpl' %}
{% if not edit %}
{% include 'partials/slug.tpl' %}
{% endif %}
{% endblock %}
