{% extends 'layout.tpl' %}
{% block header %}{% lang product_header = 'Quản lý Sản phẩm' %}{% endblock %}
{% block custom_css %}
<style type="text/css">
#sticker{
    right: 21px;
}
.sticky-wrapper{
    width: 150px
}
.datepicker[readonly] {
    background-color: #fff;
}
</style>
{% endblock custom_css %}
{% block body %}
<div class="col-md-12">
    <form id="frm-product" name="frm-product" role="form" action="{{ MODULE_URL }}save/{{ product.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}{{ REQUEST.get('back') ? '&back=' ~ REQUEST.get('back') }}" method="post" enctype="multipart/form-data">
        <input type="hidden" name="type" value="{{ product.getType?product.getType:productType }}" />
    <div class="box box-info">
        <div class="box-header with-border">
        	{% if not product.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not product.getId %}<b>{% lang product_create_title = 'Tạo Sản phẩm mới' %}</b>
                {% else %}{% lang product_edit_title = 'Chỉnh sửa Sản phẩm: ' %} <b>{{ product.getTitle }}</b>{% endif %}
            </h3>
            <div id="sticker" class="btn-group pull-right">
                <button id="submit-btn" name="submit" type="submit" value="save" class="btn btn-primary">{% lang product_save = 'Lưu' %}</button>
                <a href="#" data-toggle="dropdown" class="btn btn-primary"><i class="fa fa-caret-down"></i></a>
                <ul class="dropdown-menu">
                    <li><a data-type="review" class="save-function" href="#">{% lang product_save_review = "Chỉ lưu" %}</a></li>
                    <li><a data-type="duplicate" class="save-function" href="#">{% lang product_save_duplicate = "Lưu & Nhân bản" %}</a></li>
                    <li><a data-type="add" class="save-function" href="#">{% lang product_save_new = "Lưu & Tạo mới" %}</a></li>
                </ul>
                <button type="button" name="cancel" class="btn btn-default" onclick="location.href='{{ MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'">{% lang product_cancel = 'Bỏ qua' %}</button>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="box-body">
            <div class="nav-tabs-custom">
                <ul class="nav nav-tabs">
                    <li class="active">
                        <a id="tab-product-info" href="#product-info" data-toggle="tab">{% lang global_info = 'Thông tin' %}</a>
                    </li>
                    {% if productType == 3 %}
                    <li>
                        <a href="#product-configurable" data-toggle="tab">{% lang product_configurable = 'Sản phẩm cấu hình' %}</a>
                    </li>
                    {% endif %}
                    {% if productType == 5 %}
                    <li>
                        <a href="#product-bundle" data-toggle="tab">{% lang product_bundle = 'Sản phẩm con' %}</a>
                    </li>
                    {% endif %}
                    <li>
                        <a href="#product_images" data-toggle="tab">{% lang global_image = 'Hình ảnh' %}</a>
                    </li>
                    {% if SETTING.s('product_use_option',0) %}
                    <li>
                        <a href="#product_options" data-toggle="tab">{% lang product_option_tab = 'Tuỳ chọn' %}</a>
                    </li>
                    {% endif %}
                    <li>
                        <a href="#product_content" data-toggle="tab">{% lang global_content = 'Nội dung' %}</a>
                    </li>
                    {% if SETTING.s(REQUEST.vs(0) ~ '_allow_select_attribute', 0) %}
                    <li>
                        <a href="#product_attributes" data-toggle="tab">{% lang global_attribute = 'Thuộc tính' %}</a>
                    </li>
                    {% endif %}
                    <li>
                        <a href="#product_seo" data-toggle="tab">{% lang global_seo = 'SEO' %}</a>
                    </li>
                    <li>
                        <a href="#product_related" data-toggle="tab">{% lang product_related = 'Sản phẩm liên quan' %}</a>
                    </li>
                </ul><!-- .nav nav-tabs -->
                <div class="tab-content">
                    {% include 'Product/form.tab.detail.tpl' %}
                    {% if productType == 5 %}
                        {% include 'Product/Bundle/form.tab.tpl' %}
                    {% endif %}
                    {% if productType == 3 %}
                        {% include 'Product/Configurable/form.tab.tpl' %}
                    {% endif %}
                    {% include 'Product/form.tab.attribute.tpl' %}
                    {% include 'Product/form.tab.option.tpl' %}
                    {% include 'Product/form.tab.content.tpl' %}
                    {% include 'Product/form.tab.image.tpl' %}
                    {% include 'Product/form.tab.seo.tpl' %}
                    {% include 'Product/form.tab.related.tpl' %}
                </div><!-- .tab-content -->
            </div><!-- .nav-tabs-custom -->
        </div><!-- .box-body -->
	 	<div class="box-footer"></div><!-- .box-footer-->
	</div><!-- .box-info -->
    </form>
</div><!-- .col-md-12 -->
{% endblock body %}
{% block custom_js %}
{% if productType == constant('VSProductType::CONFIGURABLE') %}
    {% include 'Product/Configurable/js.tpl' %}
{% endif %}
{% if productType != constant('VSProductType::GROUPED') %}
    {% include 'Product/option.js.tpl' %}
<script type="text/javascript">
// Process before sumitting
$('#frm-product').submit(function(){
    // Remove template
    $('#product-option-template,#product-option-input-type-template').remove();
    {% if productType == constant('VSProductType::BUNDLE') or product.getType == constant('VSProductType::BUNDLE') %}
    $('#bundle-option-template').remove();
    {% endif %}
});
</script>
    {# Bundle functions #}
    {% if productType == constant('VSProductType::BUNDLE') or product.getType == constant('VSProductType::BUNDLE') %}
        {% include 'Product/Bundle/bundle.js.tpl' %}
    {% endif %}
{% endif %}
{% if SETTING.s(REQUEST.vs(0) ~ '_allow_select_attribute', 1) %}
    {% include 'Attribute/form.input.js.tpl' %}
{% endif %}
{% include 'Product/form.tab.related.js.tpl' %}
{% include 'partials/ajax.modal.tpl' %}
{% include 'partials/rte.tpl' %}
{% include 'partials/filer.tpl' %}
{% include 'partials/daterange.picker.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric-min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    $('#frm-product').submit(function(){
        $('.vsnumber').each(function(){
            $(this).val($(this).autoNumeric('get'));
        });
    });
    // Submit types
    $('.save-function').click(function(){
        $('#submit-btn').val($(this).data('type')).click();
    });

    // autoNumeric with defaults
    $('.vsnumber').autoNumeric('init');

    $('#has-weight').change(function(){
        if($(this).val()==0) {
            $('#weight').prop('disabled',true);
        }
        else {
            $('#weight').prop('disabled',false);
        }
    });
    $("#frm-product").validate({
        rules: {
            title: {
                required: true
            },
            sku: {
                required: true,
                remote: "{{ MODULE_URL }}checksku/{{ product.getId }}"
            },
            slug: {
                required: true
            }
        },
        messages: {
            title: {
                required: "{% lang product_input_title = "Vui lòng nhập tên sản phẩm" %}"
            },
            sku: {
                required: "{% lang noedit product_input_sku = "Vui lòng nhập mã sản phẩm" %}"
            },
            slug: {
                required: "{% lang noedit product_input_slug = "Vui lòng nhập đường dẫn SEO" %}"
            }
        },
    });

    $("#sticker").sticky({topSpacing: 60, zIndex: 999});
});
</script>
{% if not product.getId %}
	{% include 'partials/slug.tpl' %}
<script type="text/javascript">
    // Make sku auto input
    var triggerSkuInput = false;
    $('#product-title').change(function(){
        if(triggerSkuInput === false) {
            $('#product-sku').val($(this).val());
        }
    });
    // If sku has been modified, remove auto input from title
    $('#product-sku').keydown(function(){
        triggerSkuInput = true;
    });
</script>
{% endif %}
{% endblock custom_js %}
