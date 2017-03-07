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
    <form id="frm-promotion" name="frm" role="form" action="{{ MODULE_URL }}save/{{ promotion.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="{{ promotion.getId }}" />
        <div class="box">
            <div class="box-header with-border">
                {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i> {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
                <h3 class="box-title">
                {% if not edit %}{% lang promotion_create_title = 'Tạo chương trình mới' %}
                {% else %}{% lang promotion_edit_title = 'Chỉnh sửa chương trình: ' %} <b>{{ promotion.getTitle }}</b>{% endif %}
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
                        {% include 'Promotion/form.tab.info.tpl' %}
                        {% include 'Promotion/form.tab.content.tpl' %}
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
{% include 'partials/ajax.modal.tpl' %}
{% include 'partials/filer.tpl' %}
{% if not promotion.getId %}
{% include 'partials/slug.tpl' %}
{% endif %}
<script src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js" type="text/javascript"></script>
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric-min.js"></script>

{# List products javascript #}
{% set productContainerId = "product-list" %}
{% include 'Product/list.products.js.tpl' %}
{# List user javascript #}
{% set userContainerId = "user-list" %}
{% include 'User/list.users.js.tpl' %}

<script type="text/javascript">
$('#frm-promotion').submit(function(e){
    // Reset the vsnumber input mask
    $('.vsnumber').each(function(){
        $(this).val($(this).autoNumeric('get'));
    });
});

$('#product-list').on('click','.remove-product',function(){
    var $productItem = $(this).parents('.product-item');
    {% if promotion.couponCode.getId %}
    var $url = "{{ MODULE_URL }}remove/couponcode/product";
    var $productId = $(this).data('id');
    var $couponCodeId = {{ promotion.couponCode.getId }};
    $.get($url, { itemId: $productId, couponCodeId: $couponCodeId })
    .done(function(data){
        if(data.status == false) notie.alert(3, data.message, 3);
        else $productItem.remove();
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
    {% else %} $productItem.remove();
    {% endif %}
});

$('#user-list').on('click','.remove-user',function(){
    var $userItem = $(this).parents('.user-item');
    {% if promotion.couponCode.getId %}
    var $url = "{{ MODULE_URL }}remove/couponcode/user";
    var $userId = $(this).data('id');
    var $couponCodeId = {{ promotion.couponCode.getId }};
    $.get($url, { itemId: $userId, couponCodeId: $couponCodeId })
    .done(function(data){
        if(data.status == false) notie.alert(3, data.message, 3);
        else $userItem.remove();
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
    {% else %} $userItem.remove();
    {% endif %}
});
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
$("#promotion-value-type").change(function(){
    if($(this).val()=={{ constant("VSPromotionValueType::FIXED") }}){
        $('#unit').html("{% lang promotion_value_type_fixed = 'đ' %}");
    }else{
        $('#unit').html("{% lang promotion_value_type_percent = '%' %}");
    }
});
$("#promotion-type").change(function(){
    if($(this).val()=={{ constant("VSPromotionType::USE_COIN") }}){
        $('#coupon-code-type').toggle(false);
        $('#coupon-code').toggle(false);
        $('#members-products').toggle(false);
    }else{
        $('#coupon-code-type').toggle(true);
        $('#coupon-code').toggle(true);
        $('#members-products').toggle(true);
    }
});
$("#promotion-coupon-code-type").change(function(){
    if($(this).val()=={{ constant("VSPromotionCouponCodeType::MULTIPLE") }}){
        $('#member').toggle(false);
    }else{
        $('#member').toggle(true);
    }
});

</script>
<!--select type code-->
{% include 'partials/daterange.picker.tpl' %}
{% include 'partials/time.picker.tpl' %}
{% endblock %}
