{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/timepicker/bootstrap-timepicker.min.css">
<style type="text/css">
    .sticky-wrapper{
        width: 113px
    }

    .col-xs-7ths, .col-sm-7ths, .col-md-7ths, .col-lg-7ths {
    position: relative;
    min-height: 1px;
    padding-right: 10px;
    padding-left: 10px;
}
.col-xs-7ths {
    width: 14%;
    float: left;
}
@media (min-width: 768px) {
    .col-sm-7ths {
        width: 14%;
        float: left;
    }
}
@media (min-width: 992px) {
    .col-md-7ths {
        width: 14%;
        float: left;
    }
}
@media (min-width: 1200px) {
    .col-lg-7ths {
        width: 14%;
        float: left;
    }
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
                {% if not edit %}<i class="fa fa-plus-circle text-light-blue text-light-red"></i>
                {% else %}<i class="fa fa-edit text-light-blue text-light-red"></i>{% endif %}
                <h3 class="box-title">
                    {% if not edit %}{% lang store_create_title = 'Tạo cửa hàng mới' %}
                    {% else %}{% lang store_edit_title = 'Chỉnh sửa cửa hàng: ' %} <b>{{ data.getTitle }}</b>{% endif %}
                </h3>

                <div id="sticker" class="btn-group pull-right">
                    <button type="submit" class="btn btn-primary btn-add">{% lang store_save = 'Lưu' %}</button>
                    <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'">{% lang store_cancel = 'Bỏ qua' %}</button>
                </div>
            </div><!-- .box-header -->
        <div class="box-body">
            {% if edit %} <input type="hidden" name="id" value="{{data.getId}}"> {% endif %}
            <div class="row">
                <div class="form-group col-md-6">
                    <label>{% lang store_name_input='Tên cửa hàng' %}</label>
                    <input class="form-control" type="text" name="name" value="{{data.getName}}">
                </div>
                <div class="form-group col-md-6">
                    <label>{% lang store_phone_input='Số điện thoại' %}</label>
                    <input class="form-control" type="text" name="phone" value="{{data.getPhone}}">
                </div>
            </div>
            <div class="row">
                <div class="form-group col-md-6">
                    <label>{% lang store_address_input='Địa chỉ' %}</label>
                    <input class="form-control" type="text" name="address" value="{{data.getAddress}}">
                </div>
                <div class="form-group col-md-6">
                    <label>{% lang store_description_input='Mô tả' %}</label>
                    <textarea rows="3" class="form-control" id="description" name="description" placeholder="">{{data.getDescription}}</textarea>
                </div>                 
            </div>
            <div class="row">
                <div class="form-group col-md-4">
                {% set managerArr = data.getManagerId|split('|') %}
                    <label>{% lang store_manager_input='User Manager' %}</label>
                    <select id="stores_manager_id" name="manager[]" class="form-control" multiple="multiple" size="4" tabindex="1">
                        {% for row in list_user %}
                            {% if row.groups_title == 'Manager' %} 
                                {% if row.admin_id in managerArr %}
                                    <option value="{{row.admin_id}}" selected>{{row.admin_first_name}} {{row.admin_last_name}}</option>
                                {% else %}
                                    <option value="{{row.admin_id}}">{{row.admin_first_name}} {{row.admin_last_name}}</option>
                                {% endif %}
                            {% endif %}
                        {% endfor %}
                    </select>
                </div>
                <div class="form-group col-md-4">
                    {% set cashierArr = data.getCasherId|split('|') %}
                    <label>{% lang store_cashier_input='User Cashier' %}</label>
                    <select id="stores_casher_id" name="casher[]" class="form-control" multiple="multiple" size="4" tabindex="1">                        
                        {% for row in list_user %}
                            {% if row.groups_title == 'Cashier' %}
                                {% if row.admin_id in cashierArr %}
                                    <option value="{{row.admin_id}}" selected>{{row.admin_first_name}} {{row.admin_last_name}}</option>
                                {% else %}
                                    <option value="{{row.admin_id}}">{{row.admin_first_name}} {{row.admin_last_name}}</option>
                                {% endif %}
                            {% endif %}
                        {% endfor %}
                    </select>
                </div>
                <div class="form-group col-md-4">
                    {% set staffArr = data.getStaffId|split('|') %}
                    <label>{% lang store_staff_input='User Staff' %}</label>
                    <select id="stores_staff_id" name="staff[]" class="form-control" multiple="multiple" size="4" tabindex="1">                        
                        {% for row in list_user %}
                            {% if row.groups_title == 'Staff' %} 
                                {% if row.admin_id in staffArr %}
                                    <option value="{{row.admin_id}}" selected>{{row.admin_first_name}} {{row.admin_last_name}}</option>
                                {% else %}
                                    <option value="{{row.admin_id}}">{{row.admin_first_name}} {{row.admin_last_name}}</option>
                                {% endif %}
                            {% endif %}
                        {% endfor %}
                    </select>
                </div>
            </div>
            {%if products %}
            {% for key, item in products %}
            <input type="hidden" name="product[]" value="{{item.getId()}}">
                {% if loop.first %}
                <ul class="nav nav-tabs">
                    <li class="active"><a data-toggle="tab" href="#{{item.getId()}}">{{item.getTitle()}}</a></li>
                {% else %}
                    <li><a data-toggle="tab" href="#{{item.getId()}}">{{item.getTitle()}}</a></li>
                {% endif %}
                {% if loop.last  %}</ul>{%endif%}
                
            {%endfor%}
            {% for key, item in products %}
                {% if loop.first %}
                    <div class="tab-content">
                        <div id="{{item.getId}}" class="tab-pane fade in active">
                        <br /><br />
                            <div class="row">
                                <div class="form-group col-md-3"></div>
                                <div class="form-group col-md-3">
                                    <label>{% lang store_monday_input='Monday' %}</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control vsnumber" id="monday{{item.getId}}" name="monday{{item.getId}}" data-v-min="0" data-v-max="1000000000000" placeholder="" value="{{data.Product[item.getId].getMonday}}" style="text-align: right;">
                                        <span class="input-group-addon">{{item.attribute('donvi').name}}</span>
                                    </div>
                                </div>
                                <div class="form-group col-md-3">
                                    <label>{% lang store_tuesday_input='Tuesday' %}</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control vsnumber" id="tuesday{{item.getId()}}" name="tuesday{{item.getId()}}" data-v-min="0" data-v-max="1000000000000" placeholder="" value="{{data.Product[item.getId].getTuesday}}" style="text-align: right;">
                                        <span class="input-group-addon">{{item.attribute('donvi').name}}</span>
                                    </div>
                                </div>
                                <div class="form-group col-md-3">
                                    <label>{% lang store_wednesday_input='Wednesday' %}</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control vsnumber" id="wednesday{{item.getId}}" name="wednesday{{item.getId}}" data-v-min="0" data-v-max="1000000000000" placeholder="" value="{{data.Product[item.getId].getWednesday}}" style="text-align: right;">
                                        <span class="input-group-addon">{{item.attribute('donvi').name}}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-3">
                                    <label>{% lang store_thursday_input='Thursday' %}</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control vsnumber" id="thursday{{item.getId}}" name="thursday{{item.getId}}" data-v-min="0" data-v-max="1000000000000" placeholder="" value="{{data.Product[item.getId].getThursday}}" style="text-align: right;">
                                        <span class="input-group-addon">{{item.attribute('donvi').name}}</span>
                                    </div>
                                </div>
                                <div class="form-group col-md-3">
                                    <label>{% lang store_friday_input='Friday' %}</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control vsnumber" id="friday{{item.getId}}" name="friday{{item.getId}}" data-v-min="0" data-v-max="1000000000000" placeholder="" value="{{data.Product[item.getId].getFriday}}" style="text-align: right;">
                                        <span class="input-group-addon">{{item.attribute('donvi').name}}</span>
                                    </div>
                                </div>
                                <div class="form-group col-md-3">
                                    <label>{% lang store_saturday_input='Saturday' %}</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control vsnumber" id="saturday{{item.getId}}" name="saturday{{item.getId}}" data-v-min="0" data-v-max="1000000000000" placeholder="" value="{{data.Product[item.getId].getSaturday}}" style="text-align: right;">
                                        <span class="input-group-addon">{{item.attribute('donvi').name}}</span>
                                    </div>
                                </div>
                                <div class="form-group col-md-3">
                                    <label>{% lang store_sunday_input='Sunday' %}</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control vsnumber" id="sunday{{item.getId}}" name="sunday{{item.getId}}" data-v-min="0" data-v-max="1000000000000" placeholder="" value="{{data.Product[item.getId].getSunday}}" style="text-align: right;">
                                        <span class="input-group-addon">{{item.attribute('donvi').name}}</span>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                {% else %}
                        <div id="{{item.getId}}" class="tab-pane fade">
                        <br /><br />
                            <div class="row">
                                <div class="form-group col-md-3"></div>
                                <div class="form-group col-md-3">
                                    <label>{% lang store_monday_input='Monday' %}</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control vsnumber" id="monday{{item.getId}}" name="monday{{item.getId}}" data-v-min="0" data-v-max="1000000000000" placeholder="" value="{{data.Product[item.getId].getMonday}}" style="text-align: right;">
                                        <span class="input-group-addon">{{item.attribute('donvi').name}}</span>
                                    </div>
                                </div>
                                <div class="form-group col-md-3">
                                    <label>{% lang store_tuesday_input='Tuesday' %}</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control vsnumber" id="tuesday{{item.getId}}" name="tuesday{{item.getId}}" data-v-min="0" data-v-max="1000000000000" placeholder="" value="{{data.Product[item.getId].getTuesday}}" style="text-align: right;">
                                        <span class="input-group-addon">{{item.attribute('donvi').name}}</span>
                                    </div>
                                </div>
                                <div class="form-group col-md-3">
                                    <label>{% lang store_wednesday_input='Wednesday' %}</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control vsnumber" id="wednesday{{item.getId()}}" name="wednesday{{item.getId}}" data-v-min="0" data-v-max="1000000000000" placeholder="" value="{{data.Product[item.getId].getWednesday}}" style="text-align: right;">
                                        <span class="input-group-addon">{{item.attribute('donvi').name}}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-3">
                                    <label>{% lang store_thursday_input='Thursday' %}</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control vsnumber" id="thursday{{item.getId}}" name="thursday{{item.getId}}" data-v-min="0" data-v-max="1000000000000" placeholder="" value="{{data.Product[item.getId].getThursday}}" style="text-align: right;">
                                        <span class="input-group-addon">{{item.attribute('donvi').name}}</span>
                                    </div>
                                </div>
                                <div class="form-group col-md-3">
                                    <label>{% lang store_friday_input='Friday' %}</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control vsnumber" id="friday{{item.getId}}" name="friday{{item.getId}}" data-v-min="0" data-v-max="1000000000000" placeholder="" value="{{data.Product[item.getId].getFriday}}" style="text-align: right;">
                                        <span class="input-group-addon">{{item.attribute('donvi').name}}</span>
                                    </div>
                                </div>
                                <div class="form-group col-md-3">
                                    <label>{% lang store_saturday_input='Saturday' %}</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control vsnumber" id="saturday{{item.getId}}" name="saturday{{item.getId}}" data-v-min="0" data-v-max="1000000000000" placeholder="" value="{{data.Product[item.getId].getSaturday}}" style="text-align: right;">
                                        <span class="input-group-addon">{{item.attribute('donvi').name}}</span>
                                    </div>
                                </div>
                                <div class="form-group col-md-3">
                                    <label>{% lang store_sunday_input='Sunday' %}</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control vsnumber" id="sunday{{item.getId}}" name="sunday{{item.getId}}" data-v-min="0" data-v-max="1000000000000" placeholder="" value="{{data.Product[item.getId].getSunday}}" style="text-align: right;">
                                        <span class="input-group-addon">{{item.attribute('donvi').name}}</span>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                {%endif%}
                {% if loop.last  %}</div> {%endif%}
            {%endfor%}
            {% endif %}
            
          <!--   <div class="row">
                <div class="form-group col-md-12">
                <label>{% lang store_image_input='Hình ảnh cửa hàng' %}</label>
                {% if SETTING.s(REQUEST.vs(0) ~ '_show_image', 1) %}
                    {% include 'File/data.tpl' %}
                {% endif %}
                </div>
            </div> -->
        </div><!-- /.box -->
    </form>
</div>

{% endblock %}
{% block custom_js %}

{% include 'partials/filer.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric-min.js"></script>
<script type="text/javascript">
    $('.vsnumber').autoNumeric('init');
 
    $('#frm').submit(function(){
        $('.vsnumber').each(function(){
            $(this).val($(this).autoNumeric('get'));
        });
    });
</script>
{% endblock %}
