{% extends 'layout.tpl' %} 
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/timepicker/bootstrap-timepicker.min.css">
<style type="text/css">
.sticky-wrapper {
    width: 113px
}

#code-container {
    border: 1px solid #ccc;
    padding: 5px;
    background: #efefef;
    margin-bottom: 20px;
}

#code-container input {
    text-align: center;
    font-size: 20px;
    font-weight: bold;
}

</style>
{% include 'Product/list.products.css.tpl' %} 
{% include 'User/list.users.css.tpl' %}
{% endblock %} 
{% block header %} 
{{ LANG.t(REQUEST.vs(0) ~ '_header', 'Quản lý chương trình') }} 
{% endblock %} 
{% block body %}
<div class="col-md-12">
    <!-- Default box -->
    <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}save/{{ data.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" method="post" enctype="multipart/form-data">
        <div class="box">
            <div class="box-header with-border">
                {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i> {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
                <h3 class="box-title">
                {% if not edit %}{% lang promotion_create_title = 'Tạo chương trình mới' %}
                {% else %}{% lang promotion_edit_title = 'Chỉnh sửa chương trình: ' %} <b>{{ data.getTitle }}</b>{% endif %}
            </h3>
                <div id="sticker" class="btn-group pull-right">
                    <button type="submit" class="btn btn-primary">{% lang promotion_save = 'Lưu' %}</button>
                    <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'">{% lang promotion_cancel = 'Bỏ qua' %}</button>
                </div>
            </div>
            <!-- .box-header -->
            <div class="box-body">

                <div class="nav-tabs-custom">
                    <ul class="nav nav-tabs">
                        <li class="active">
                            <a href="#info" data-toggle="tab">{% lang promotion_info = 'Thông tin chương trình' %}</a>
                        </li>                        
                        <li>
                            <a href="#content" data-toggle="tab">{% lang promotion_content = 'Nội dung chi tiết' %}</a>
                        </li>
                    </ul>
               
                    <div class="tab-content" >
                        <div id="info" class="tab-pane active">
                            <div class="row">
                                <div class="col-md-6">
                                    <!--md-6 title-->
                                    <div class="form-group">
                                        <label for="promotions_title">{% lang promotion_title = 'Tiêu đề' %} <small class="label bg-red">{% lang promotion_required = 'Bắt buộc' %}</small></label>
                                        <input type="text" class="form-control" id="promotions_title" name="promotions_title" placeholder="{% lang noedit promotion_title_placeholder = 'Nhập vào tên chương trình' %}" value="{{ data.getTitle }}">
                                        <p class="help-block">{% lang promotion_title_help = "Ví dụ: Chương trình khuyến mãi 25% Noel 2016" %}.</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="row picker-container">
                                        <div class="form-group col-md-6">
                                            <label>{% lang promotion_start_day = "Thời gian bắt đầu" %}</label>
                                            <div class="input-group">
                                                <div class="input-group-addon">
                                                    <i class="fa fa-calendar"></i>
                                                </div>
                                                <input {% if edit %} value="{{data.startDay | slice(0,10)}}" {%endif%} type="text" name="promotions_start_date" class="datepicker form-control" placeholder="{{ SETTING.s('datetime_date_format'," dd/mm/yyyy ") }}" />
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>{% lang promotion_end_day = "Thời gian kết thúc" %}</label>
                                            <div class="input-group">
                                                <div class="input-group-addon">
                                                    <i class="fa fa-calendar"></i>
                                                </div>
                                                <input {% if edit %} value="{{data.endDay | slice(0,10)}}" {%endif%} type="text" name="promotions_end_date" class="datepicker form-control" placeholder="{{ SETTING.s('datetime_date_format'," dd/mm/yyyy ") }}" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <div class="input-group bootstrap-timepicker timepicker">
                                                <div class="input-group-addon">
                                                    <i class="fa fa-clock-o"></i>
                                                </div>
                                                <input id="timepicker" {% if edit %} value="{{data.startDay | slice(11,8)}}" {%endif%} type="text" name="promotions_start_time" class="form-control" />
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <div class="input-group bootstrap-timepicker timepicker">
                                                <div class="input-group-addon">
                                                    <i class="fa fa-clock-o"></i>
                                                </div>
                                                <input id="timepicker2" {% if edit %} value="{{data.endDay | slice(11,8)}}" {%endif%} type="text" name="promotions_end_time" class="form-control" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-3">
                                    <label>{% lang promotion_min_value='Giá trị thấp nhất' %}</label>
                                    <div class="input-group">
                                        <input type="text" value="{{ data.getValue }}" name="promotions_min_value" class="vsnumber form-control">
                                        <span class="input-group-addon" >{% lang product_currency_default = 'đ' %}</span>
                                    </div>
                                    <p class="help-block">{% lang promotion_min_value_help = "Giá trị thấp nhất áp dụng chương trình" %}.</p>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label>{% lang promotion_value_type = "Loại giá trị" %}</label>
                                    <select id="promotions_value_type" name="promotions_value_type" class="form-control">
                                        {% for value,text in constant("VSPromotionValueType::TYPE") %}
                                        <option value="{{ value }}">{{ LANG.t('promotion_value_type_'~value,text) }}</option>
                                        {% endfor %}
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label id="label-value">{% lang promotion_value='Giá trị khuyến mãi' %}</label>
                                    <div class="input-group">
                                        <input type="text" value="{{ data.getValue }}" name="promotions_value" class="form-control">
                                        <span id="unit" class="input-group-addon">{% lang product_currency_default = 'đ' %}</span>
                                    </div>
                                </div>
                                <div class="form-group col-md-3">
                                    <label>{% lang promotion_status = 'Trạng thái' %}</label>
                                    <div class="checkbox">
                                        <input type="hidden" name="promotions_status" value="0">
                                        <input type="checkbox" name="promotions_status" class="minimal" value="1" {% if not data or data.getStatus %} checked {% endif %}> {% lang promotion_active = 'Kích hoạt' %}
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label>{% lang promotion_type = 'Loại khuyến mãi' %}</label>
                                            <select id="promotion-type" class="form-control" name="promotions_type">
                                                {% for value,text in constant("VSPromotionType::TYPE") %}
                                                <option value="{{ value }}">{{ LANG.t('promotion_type_'~value,text) }}</option>
                                                {% endfor %}
                                            </select>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>{% lang promotion_coupon_code_type = 'Loại mã khuyến mãi' %}</label>
                                            <select class="form-control" name="promotion_coupon_codes_type" id='promotion_coupon_codes_type'>
                                                {% for value,text in constant("VSPromotionCouponCodeType::TYPE") %}
                                                <option value="{{ value }}">{{ LANG.t('promotion_coupon_code_type_'~value, text) }}</option>
                                                {% endfor %}
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                        <div id="code_promotion">
                            <div class="row">
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <label>{% lang promotion_coupon_code = "Mã khuyến mãi" %}</label>
                                        <p class="help-block">{% lang promotion_coupon_code_hint = "Bấm nút tạo mã ngẫu nhiên hoặc nhập vào mã theo ý bạn" %}.</p>
                                    </div>
                                    <div class="col-md-3">
                                        <div id="code-container">
                                            <input class="form-control" id="promotion-coupon-code" type="text" name="promotion_coupon_code" value="" />
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <button id="generate-btn" type="button" class="btn btn-info">{% lang promotion_coupon_code_generate_btn = "Tạo mã" %}</button>
                                    </div>
                                </div>
                            </div>
                            <div class="row" id="member">
                                <div class="col-md-3 form-group">
                                    <label>{% lang promotion_applying_users = "Thành viên nhận ưu đãi" %}</label>
                                </div>
                                <div class="col-md-9">
                                    <button id="add-users" data-url="{{ BASE_URL }}{{ BASE_ADMIN }}?vs=user/selectList&containerId=user-list" data-toggle="modal" data-target="#modal-ajax" type="button" class="btn btn-info">{% lang promotion_choose_user_btn = "Chọn thành viên" %}</button>
                                </div>
                                <div class="col-md-12" id="user-list">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3 form-group">
                                    <label>{% lang promotion_applying_products = "Sản phẩm áp dụng chương trình" %}</label>
                                </div>
                                <div class="col-md-9">
                                    <button id="add-products" data-url="{{ BASE_URL }}{{ BASE_ADMIN }}?vs=product/selectList&containerId=product-list" data-toggle="modal" data-target="#modal-ajax" type="button" class="btn btn-info">{% lang promotion_choose_product_btn = "Chọn sản phẩm" %}</button>
                                </div>
                                <div class="col-md-12" id="product-list">
                                </div>
                            </div>
                        </div>
                        </div>
                        <div id="content" class="tab-pane"> 
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="promotions_intro">{% lang promotion_intro = 'Giới thiệu ngắn' %}</label>
                                        <textarea rows="3" class="form-control" name="promotions_intro" placeholder="{% lang noedit promotion_intro_placeholder = 'Nhập vào mô tả chương trình' %}">{{ data.getIntro }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="promotions_content">{% lang promotion_content = 'Nội dung chương trình' %}</label>
                                        <textarea class="form-control vcms-rte" name="promotions_content" placeholder="{% lang noedit promotion_content_placeholder = 'Nhập vào nội dung chi tiết chương trình' %}">{{ data.getContent }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    {% if SETTING.s(REQUEST.vs(0) ~ '_show_image', 1) %}
                                        {% include 'File/data.tpl' %}
                                    {% endif %}
                                </div>          
                            </div>
                            
                        </div>
                    </div>
                 </div>
            </div>
            <!-- /.box-body -->
        </div>
        <!-- /.box -->
    </form>
</div>
{% endblock %} 
{% block custom_js %} 
{% include 'partials/ajax.model.tpl' %} 
{% set productContainerId = 'product-list' %}
{% include 'Product/list.products.js.tpl' %} 
{% set userContainerId = 'user-list' %} 
{% include 'User/list.users.js.tpl' %}
{% include 'partials/filer.tpl' %}
{% if not edit %}
{% include 'partials/slug.tpl' %}
{% endif %}
<script src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js" type="text/javascript"></script>
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric-min.js"></script>
<script type="text/javascript">
// Generate multiple times coupon code
$('#generate-btn').click(function() {
    var url = "{{ MODULE_URL }}generateCouponCode";
    $.get(url, function(data) {
        $('#promotion-coupon-code').val(data[0]);
    });
});
// autoNumeric with defaults
$('.vsnumber').autoNumeric('init');
$("#sticker").sticky({
    topSpacing: 60,
    zIndex: 999
});
$("#promotions_value_type").change(function(){
    if($(this).val()==2){
        $('#unit').html("{% lang product_currency_default = 'đ' %}");
    }else{
        $('#unit').html("{% lang product_currency_percent = '%' %}");
    }
});
$("#promotion-type").change(function(){
    if($(this).val()==1){
        $('#promotion_coupon_codes_type').attr('disabled','disabled');
        $('#code_promotion').css('display','none');
    }else{
        $('#promotion_coupon_codes_type').removeAttr('disabled');
        $('#code_promotion').css('display','block');
    }
});
$("#promotion_coupon_codes_type").change(function(){

    if($(this).val()==2){
        $('#member').css('display','none');
    }else{
        $('#member').css('display','block');
    }
});

</script>
<!--selsect type code-->
{% include 'partials/daterange.picker.tpl' %} {% include 'partials/time.picker.tpl' %} {% endblock %}
