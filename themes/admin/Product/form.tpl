{% extends 'layout.tpl' %}
{% block header %}{% lang product_header = 'Quản lý Sản phẩm' %}{% endblock %}
{% block custom_css %}
<style type="text/css">
    #sticker{
        right: 21px;
    }
    .sticky-wrapper{
        width: 120px
    }
</style>
{% endblock custom_css %}
{% block body %}
<div class="col-md-12">
    <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}save/{{ product.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}{{ REQUEST.get('back') ? '&back=' ~ REQUEST.get('back') }}" method="post" enctype="multipart/form-data">
    <div class="box box-info">
        <div class="box-header with-border">
        	{% if not product.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not product.getId %}<b>{% lang products_create_title = 'Tạo Sản phẩm mới' %}</b>
                {% else %}{% lang products_edit_title = 'Chỉnh sửa Sản phẩm: ' %} <b>{{ product.getTitle }}</b>{% endif %}
            </h3>
            <div id="sticker" class="pull-right">
                <button type="submit" class="btn btn-primary">{% lang products_save = 'Lưu' %}</button>
                <button type="button" name="cancel" class="btn btn-default" onclick="location.href='{{ MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'">{% lang products_cancel = 'Bỏ qua' %}</button>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="box-body">
            <div class="nav-tabs-custom">
                <ul class="nav nav-tabs">
                    <li class="active">
                        <a href="#product_info" data-toggle="tab">{% lang global_info = 'Thông tin' %}</a>
                    </li>
                    {% if listAttributes is defined %}
                    <li>
                        <a href="#product_attributes" data-toggle="tab">{% lang global_attribute = 'Thuộc tính' %}</a>
                    </li>
                    {% endif %}
                    <li>
                        <a href="#product_content" data-toggle="tab">{% lang global_content = 'Nội dung' %}</a>
                    </li>
                    <li>
                        <a href="#product_images" data-toggle="tab">{% lang global_image = 'Hình ảnh' %}</a>
                    </li>
                    <li>
                        <a href="#product_seo" data-toggle="tab">{% lang global_seo = 'SEO' %}</a>
                    </li>
                </ul><!-- .nav nav-tabs -->
                <div class="tab-content">
                    <div id="product_info" class="tab-pane active">
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="products_title">{% lang products_title = 'Tiêu đề' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                                <input type="text" class="form-control inputSlug" id="products_title" name="products_title" placeholder="" value="{{ product.getTitle }}">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="products_title">{% lang products_code = 'Mã sản phẩm' %}</label>
                                <input type="text" class="form-control" id="products_code" name="products_code" placeholder="" value="{{ product.getCode }}">
                            </div>
                        </div><!-- .row -->
                        <div class="row">
                        {% if SETTING.s(REQUEST.vs(0) ~ '_price', '1') %}
                            <div class="form-group col-md-6">
                                <label for="products_price">{% lang products_price = 'Giá bán' %}</label>
                                <input type="text" class="form-control price_format" id="products_price" name="products_price" placeholder="" value="{{ product.getPrice }}" data-inputmask="'alias': 'numeric'"/>
                            </div>
                        {% endif %}
                        {% if SETTING.s(REQUEST.vs(0) ~ '_discount_price', '1') %}
                            <div class="form-group col-md-6">
                                <label for="products_discount_price">{% lang products_discount_price = 'Giá giảm' %}</label>
                                <input type="text" class="form-control price_format" id="products_discount_price" name="products_discount_price" placeholder="" value="{{ product.getDiscountPrice }}" data-inputmask="'alias': 'numeric'"/>
                            </div>
                        {% endif %}
                        </div><!-- .row -->
                        <div class="row">
                            {% if SETTING.s(REQUEST.vs(0) ~ '_show_categories', 1) %}
                                <div class="form-group col-md-6">
                                    <label>{% lang products_categories_id = 'Danh mục' %}</label>
                                    {% set catprefix = 'products_' %}
                                    {% set data = product %}
                                    {% include 'Category/checklist.tpl' %}
                                </div>
                            {% endif %}
                            {% if SETTING.s(REQUEST.vs(0) ~ '_show_properties', 0) %}
                                <div class="form-group col-md-6">
                                    <label for="products_labels">{% lang product_simple_properties = "Các thuộc tính đơn giản" %}</label>
                                    {% set fieldName = 'products_labels' %}
                                    {% set data = product %}
                                    {% include 'Label/checklist.tpl' %}
                                </div>
                            {% endif %}
                        </div><!-- .row -->
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label>{% lang adminmenu_status = "Trạng thái" %}</label>
                                <div class="radio">
                                    <label class="no-padding">
                                        <input type="radio" name="products_status" value="1"{{ product.getStatus or product.getStatus is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = "Kích hoạt" %}
                                    </label>
                                </div>
                                <div class="radio">
                                    <label class="no-padding">
                                        <input type="radio" name="products_status" value="0"{{ product.getStatus is defined and product.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = "Vô hiệu hóa" %}
                                    </label>
                                </div>
                            </div>
                            {% if SETTING.s(REQUEST.vs(0) ~ '_link_to_product', 0) %}
                                <div class="form-group col-md-6">
                                    <label for="list_products">{{ LANG.t(REQUEST.vs(0) ~ '_select_product_link', 'Chọn sản phẩm liên kết') }}</label>
                                    <select id="list_products" name="list_products[]" class="form-control" multiple="multiple">
                                    {% for productLink in listProductsLink %}
                                        <option value="{{ productLink.getId }}" selected="selected" title="{{ productLink.getTitle }}">
                                            {{ productLink.getTitle }}
                                        </option>
                                    {% endfor %}
                                    </select>
                                </div>
                            {% endif %}
                        </div><!-- .row -->
                    </div><!-- #product_content -->
                    {% if listAttributes is defined %}
                    <div id="product_attributes" class="tab-pane">
                        {% include 'Attribute/list.tpl' %}
                    </div><!-- #product_attributes -->
                    {% endif %}
                    <div id="product_content" class="tab-pane">
                        <div class="form-group">
                                <label for="products_intro">{% lang products_intro = 'Giới thiệu tóm tắt' %}</label>
                                <textarea rows="3" class="form-control" id="products_intro" name="products_intro" placeholder="">{{ product.getIntro }}</textarea>
                            </div>
                        <div class="form-group">
                            <label for="products_content">{% lang products_content = 'Nội dung' %}</label>
                            <textarea rows="3" class="form-control vcms-rte" id="products_content" name="products_content" placeholder="">{{ product.getContent }}</textarea>
                        </div>
                    </div>
                    <div id="product_images" class="tab-pane">
                        {% set showFileResponsive = SETTING.s(REQUEST.vs(0) ~ '_show_file_image_responsive' , '1') %}
                        {% include 'File/data.tpl' %}
                    </div>
                    <div id="product_seo" class="tab-pane">
                        <div class="form-group">
                            <label for="products_slug">{% lang products_slug = 'SEO link' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                            {{ product.getParentSlug }}<input type="text" class="form-control returnSlug inputSlug" id="products_slug" name="products_slug" placeholder="" value="{{ product.getSlug }}"/>
                        </div>
                        <div class="form-group">
                            <label for="products_title_tag">{% lang products_title_tag = 'Tag tiêu đề' %}</label>
                            <input type="text" class="form-control" id="products_title_tag" name="products_title_tag" placeholder="" value="{{ product.getTitleTag }}"/>
                        </div>
                        <div class="form-group">
                            <label for="products_keyword">{% lang products_meta_keyword = 'Thẻ Meta keyword' %}</label>
                            <input type="text" class="form-control" id="products_meta_keyword" name="products_meta_keyword" placeholder="" value="{{ product.getMetaKeyword }}"/>
                        </div>
                        <div class="form-group">
                            <label for="products_description">{% lang products_meta_description = 'Thẻ Meta description' %}</label>
                            <textarea rows="3" class="form-control" id="products_meta_description" name="products_meta_description" placeholder="">{{ product.getMetaDescription }}</textarea>
                        </div>
                    </div><!-- #product_seo -->
                </div><!-- .tab-content -->
            </div><!-- .nav-tabs-custom -->
        </div><!-- .box-body -->
	 	<div class="box-footer"></div><!-- .box-footer-->
	</div><!-- .box-info -->
    </form>
</div><!-- .col-md-12 -->
{% endblock body %}
{% block custom_js %}
{% include 'partials/rte.tpl' %}
{% include 'partials/filer.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}jquery-price-format/jquery.price_format.min.js"></script>
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        $('.price_format').priceFormat({
            prefix: '',
            thousandsSeparator: '.',
            centsSeparator: '',
            centsLimit: 0
        });

        $("#frm").validate({
            rules: {
                products_title: {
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