{% extends 'layout.tpl' %}
{% block header %}{% lang product_header = 'Quản lý Sản phẩm' %}{% endblock %}
{% block custom_css %}
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}Product/assets/css/dist/product.css">
<style type="text/css">
.date-picker[readonly],
.special-picker[readonly] {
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
                {% else %}{% lang product_edit_title = 'Chỉnh sửa Sản phẩm: ' %} <b>{{ product.getTitle|raw }}</b>{% endif %}
            </h3>
            <div id="sticker" class="pull-right">
                <div class="pull-right btn-group">
                    <button id="submit-btn" name="submit" type="submit" value="save" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                    <a href="#" data-toggle="dropdown" class="btn btn-primary"><i class="fa fa-caret-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><a data-type="review" class="save-function" href="#">{% lang product_save_review = "Chỉ lưu" %}</a></li>
                        <li><a data-type="duplicate" class="save-function" href="#">{% lang product_save_duplicate = "Lưu & Nhân bản" %}</a></li>
                        <li><a data-type="add" class="save-function" href="#">{% lang product_save_new = "Lưu & Tạo mới" %}</a></li>
                    </ul>
                    <button type="button" name="cancel" class="btn btn-default" onclick="location.href='{{ MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'"><i class="fa fa-close"></i> {% lang global_cancel = 'Bỏ qua' %}</button>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="box-body">
            <div class="nav-tabs-custom">
                {% if SETTING.s(REQUEST.vs(0) ~ '_show_tab', 1) %}
                <ul class="nav nav-tabs">
                    <li class="active"><a id="tab-product-info" href="#product-info" data-toggle="tab">{% lang global_info = 'Thông tin' %}</a></li>
                    {% if productType == constant('VSProductType::CONFIGURABLE') %}
                    <li><a href="#product-configurable" data-toggle="tab">{% lang product_configurable = 'Sản phẩm cấu hình' %}</a></li>
                    {% endif %}
                    {% if productType == constant('VSProductType::GROUPED') %}
                    <li><a href="#product-grouped" data-toggle="tab">{% lang product_grouped = 'Sản phẩm nhóm' %}</a></li>
                    {% endif %}
                    {% if productType == constant('VSProductType::BUNDLE') %}
                    <li><a href="#product-bundle" data-toggle="tab">{% lang product_bundle = 'Sản phẩm con' %}</a></li>
                    {% endif %}
                    {% if SETTING.s(REQUEST.vs(0) ~ '_fileinput_show_image', 1) %}
                    <li><a href="#product_images" data-toggle="tab">{% lang global_image = 'Hình ảnh' %}</a></li>
                    {% endif %}
                    {% if SETTING.s(REQUEST.vs(0) ~ '_show_document', 0) %}
                    <li><a href="#product_documents" data-toggle="tab">{% lang product_document = 'Tài liệu' %}</a></li>
                    {% endif %}
                    {% if SETTING.s('product_use_option',0) %}
                    <li><a href="#product_options" data-toggle="tab">{% lang product_option_tab = 'Tuỳ chọn' %}</a></li>
                    {% endif %}
                    {% if SETTING.s(REQUEST.vs(0) ~ '_show_content', 0) %}
                    <li><a href="#product_content" data-toggle="tab">{% lang global_content = 'Nội dung' %}</a></li>
                    {% endif %}
                    {% if SETTING.s(REQUEST.vs(0) ~ '_use_business', 0) %}
                    <li><a href="#product-businesses" data-toggle="tab">{% lang product_tab_business = 'Doanh nghiệp' %}</a></li>
                    {% endif %}
                    {% if SETTING.s(REQUEST.vs(0) ~ '_allow_select_attribute', 0) %}
                    <li><a href="#product_attributes" data-toggle="tab">{% lang global_attribute = 'Thuộc tính' %}</a></li>
                    {% endif %}
                    {% if SETTING.s(REQUEST.vs(0) ~ '_show_tab_seo', 1) %}
                    <li><a href="#product_seo" data-toggle="tab">{% lang global_seo = 'SEO' %}</a></li>
                    {% endif %}
                    {% if SETTING.s(REQUEST.vs(0) ~ '_has_related_product',0) %}
                    <li><a href="#product_related" data-toggle="tab">{% lang product_related = 'Sản phẩm liên quan' %}</a></li>
                    {% endif %}
                    {% if SETTING.s(REQUEST.vs(0) ~ '_has_related_article',0) %}
                    <li><a href="#article_related" data-toggle="tab">{% lang product_related_article = 'Bài viết liên quan' %}</a></li>
                    {% endif %}
                </ul><!-- .nav nav-tabs -->
                {% endif %}
                <div class="tab-content">
                    {% include 'Product/form.tab.detail.tpl' %}
                    {% if productType == constant('VSProductType::CONFIGURABLE') %}{% include 'Product/Configurable/form.tab.tpl' %}{% endif %}
                    {% if productType == constant('VSProductType::GROUPED') %}{% include 'Product/Grouped/form.tab.tpl' %}{% endif %}
                    {% if productType == constant('VSProductType::BUNDLE') %}{% include 'Product/Bundle/form.tab.tpl' %}{% endif %}
                    {% include 'Product/form.tab.attribute.tpl' %}
                    {% include 'Product/form.tab.option.tpl' %}
                    {% include 'Product/form.tab.content.tpl' %}
                    {% include 'Product/form.tab.image.tpl' %}
                    {% include 'Product/form.tab.document.tpl' %}
                    {% include 'Product/form.tab.business.tpl' %}
                    {% include 'Product/form.tab.seo.tpl' %}
                    {% include 'Product/form.tab.related.tpl' %}
                    {% include 'Product/form.tab.article.tpl' %}
                </div><!-- .tab-content -->
            </div><!-- .nav-tabs-custom -->
        </div><!-- .box-body -->
	 	<div class="box-footer"></div><!-- .box-footer-->
	</div><!-- .box-info -->
    </form>
</div><!-- .col-md-12 -->
{% endblock body %}
{% block custom_js %}
{% include 'Product/form.js.tpl' %}
{% endblock custom_js %}
