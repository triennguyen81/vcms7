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
    <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}save/{{ product.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}{{ REQUEST.get('back') ? '&back=' ~ REQUEST.get('back') }}" method="post" enctype="multipart/form-data">
        <input type="hidden" name="products_type" value="{{ product.getType?product.getType:productType }}" />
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
                        <a href="#product_info" data-toggle="tab">{% lang global_info = 'Thông tin' %}</a>
                    </li>
                    {% if productType == 5 %}
                    <li>
                        <a href="#product_bundle" data-toggle="tab">{% lang product_bundle = 'Sản phẩm con' %}</a>
                    </li>
                    {% endif %}
                    <li>
                        <a href="#product_images" data-toggle="tab">{% lang global_image = 'Hình ảnh' %}</a>
                    </li>
                    <li>
                        <a href="#product_options" data-toggle="tab">{% lang product_option_tab = 'Tuỳ chọn' %}</a>
                    </li>
                    <li>
                        <a href="#product_content" data-toggle="tab">{% lang global_content = 'Nội dung' %}</a>
                    </li>
                    {% if SETTING.s(REQUEST.vs(0) ~ '_allow_select_attribute', 1) %}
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
                        {% include 'Product/form.tab.bundle.tpl' %}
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
{# Load jQuery UI if product is not grouped type #}
{% if productType != 4 %}
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/jQueryUI/jquery-ui.min.js"></script>
    {% include 'Product/form.tab.option.js.tpl' %}
<script type="text/javascript">
// Process before sumitting
$('#frm').submit(function(){
    // Remove template
    $('#product-option-template,#product-option-input-type-template').remove();
    {% if productType == 5 or product.getType == 5 %}
    $('#bundle-option-template').remove();
    {% endif %}
});
</script>
    {# Bundle functions #}
    {% if productType == 5 or product.getType == 5 %}
        {% include 'Product/bundle.js.tpl' %}
        {% include 'partials/ajax.model.tpl' %}
    {% endif %}
{% endif %}
{% if attributeSets %}
    {% include 'Attribute/form.input.js.tpl' %}
{% endif %}
{% include 'partials/rte.tpl' %}
{% include 'partials/filer.tpl' %}
{% include 'partials/daterange.picker.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric-min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    // Submit types
    $('.save-function').click(function(){
        $('#submit-btn').val($(this).data('type')).click();
    });

    // autoNumeric with defaults
    $('.vsnumber').autoNumeric('init');

    // Make sku auto input
    var triggerSkuInput = false;
    $('#products_title').keydown(function(){
        if(triggerSkuInput === false) {
            $('#products_sku').val($(this).val());
        }
    });
    // If sku has been modified, remove auto input from title
    $('#products_sku').keydown(function(){
        triggerSkuInput = true;
    });

    $('#has-weight').change(function(){
        if($(this).val()==0) {
            $('#weight').prop('disabled',true);
        }
        else {
            $('#weight').prop('disabled',false);
        }
    });
    $("#frm").validate({
        rules: {
            products_title: {
                required: true
            },
            products_sku: {
                required: true
            },
            products_slug: {
                required: true
            },
            products_categories_id: {
                required: true
            }
        }
    });

    $("#sticker").sticky({topSpacing: 60, zIndex: 999});

    {% if SETTING.s(REQUEST.vs(0) ~ '_link_to_product', 0) %}
        $('#list_products').select2({
            language: 'vi',
            ajax: {
                url: "{{ REQUEST.r ~ REQUEST.vs(0) }}/searchByTitle",
                dataType: 'json',
                delay: 500,
                tags: true,
                data: function (params) {
                    return {
                        kw: params.term, // search term
                        page: params.page
                    };
                },
                processResults: function (data, params) {
                    // parse the results into the format expected by Select2
                    // since we are using custom formatting functions we do not need to
                    // alter the remote JSON data, except to indicate that infinite
                    // scrolling can be used
                    params.page = params.page || 1;

                    return {
                        results: data,
                        pagination: {
                            more: (params.page * 30) < data.total_count
                        }
                    };
                },
                cache: true
            },
            escapeMarkup: function (markup) { return markup; }, // let our custom formatter work
            minimumInputLength: 1,
            templateResult: formatProduct, // omitted for brevity, see the source of this page
            templateSelection: formatProductSelection // omitted for brevity, see the source of this page
        });
    {% endif %}
});

function formatProduct (product) {
    var markup = '';

    if (product['image'] != undefined && product['title'] != undefined) {
        markup = "<div class='select2-result-product clearfix'>" +
        "<div class='select2-result-product__avatar'><img src='" + product['image'] + "' /></div>" +
        "<div class='select2-result-product__meta'>" +
        "<div class='select2-result-product__title'>" + product['title'] + "</div>";
    } else {
        if (product['error'] != undefined) {
            markup = "<div class='select2-result-product clearfix'>" + product['error'] + "</div>";
        } else {
            markup = '{% lang global_find_not_found = "Không tìm thấy kết quả nào phù hợp." %}';
        }
    }

    return markup;
}

function formatProductSelection (product) {
    return product['title'];
}
</script>
{% if not product.getId %}
	{% include 'partials/slug.tpl' %}
{% endif %}
{% endblock custom_js %}
