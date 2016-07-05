{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block header %}{% lang products_header = 'Quản lý Sản phẩm' %}{% endblock %}
{% block body %}
{% hasperm 'product/add' 'product/edit' %}
<div class="col-md-12">
    <hasperm>
    <!-- Default box -->
    <div class="box">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not edit %}<b>{% lang products_create_title = 'Tạo Sản phẩm mới' %}</b>
                {% else %}{% lang products_edit_title = 'Chỉnh sửa Sản phẩm: ' %} <b>{{ data.getTitle }}</b>{% endif %}
            </h3>
        </div>
        <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}/{{ data.getId }}" method="post" enctype="multipart/form-data">
            <div class="box-body">
                <div class="form-group">
                    <label for="products_title">{% lang products_title = 'Tiêu đề' %} <small class="label bg-red">{% lang products_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="form-control inputSlug" id="products_title" name="products_title" placeholder="" value="{{ data.getTitle }}">
                </div>
                <div class="form-group">
                    <label for="products_slug">{% lang products_slug = 'SEO link' %} <small class="label bg-red">{% lang products_required = 'Bắt buộc' %}</small></label>
                    {{ data.getParentSlug }}<input type="text" class="form-control returnSlug inputSlug" id="products_slug" name="products_slug" placeholder="" value="{{ data.getSlug }}"/>
                </div>
                <div class="form-group">
                    <label>{% lang products_categories_id = 'Danh mục' %} <small class="label bg-red">{% lang products_required = 'Bắt buộc' %}</small></label>
                    {% set catprefix = 'products_' %}
                    {% include 'Product/checklist.tpl' %}
                </div>
                <div class="form-group">
                    <label for="products_intro">{% lang products_intro = 'Intro' %}</label>
                    <textarea rows="3" class="form-control" id="products_intro" name="products_intro" placeholder="">{{ data.getIntro }}</textarea>
                </div>
                <div class="form-group">
                    <label for="products_content">{% lang products_content = 'Nội dung' %}</label>
                    <textarea rows="3" class="form-control vcms-rte" id="products_content" name="products_content" placeholder="">{{ data.getContent }}</textarea>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <label>{% lang products_option = 'Tùy chọn' %}</label>                    
                        <div class="checkbox">
                            <input type="hidden" name="products_promotion" value="0">
                            <input type="checkbox" id="products_promotion" name="products_promotion" class="minimal" value="1" {% if data.getPromotion %} checked {% endif %}> {% lang products_promotion = 'Khuyến mãi' %}
                        </div>
                        <div class="checkbox">
                            <input type="hidden" name="products_selling" value="0">
                            <input type="checkbox" id="products_selling" name="products_selling" class="minimal" value="1" {% if data.getSelling %} checked {% endif %}> {% lang products_selling = 'Bán chạy' %}
                        </div>
                        <div class="checkbox">
                            <input type="hidden" name="products_save" value="0">
                            <input type="checkbox" id="products_save" name="products_save" class="minimal" value="1" {% if data.getSave %} checked {% endif %}> {% lang products_save = 'Còn hàng' %}
                        </div>                  
                     </div>   
                </div>
                <div class="row">
                    <div class="col-xs-4">
                        <div class="form-group">
                            <label for="products_orgin">{% lang products_orgin = 'Xuất xứ' %}</label>
                            <input type="text" class="form-control" id="products_orgin" name="products_orgin" placeholder="" value="{{ data.getOrgin }}"/>
                        </div>
                    </div>
                </div>
                <div class="row">
                {% if SETTING.s(REQUEST.vs(0) ~ '_price', '1') %}
                    <div class="col-xs-4">
                        <div class="form-group" title="{{SETTING.s(REQUEST.vs(0) ~ '_price', '1')}}">
                            <label for="products_price">{% lang products_price = 'Giá bán' %}</label>
                            <input type="text" class="form-control" id="products_price" name="products_price" placeholder="" value="{{ data.getPrice }}" data-inputmask="'alias': 'numeric'"/>
                        </div>
                    </div>
                {% endif %}
                 {% if SETTING.s(REQUEST.vs(0) ~ 'discount_price', '1') %}
                    <div class="col-xs-4">
                        <div class="form-group">
                            <label for="products_discount_price">{% lang products_discount_price = 'Giá giảm' %}</label>
                            <input type="text" class="form-control" id="products_discount_price" name="products_discount_price" placeholder="" value="{{ data.getDiscountPrice }}" data-inputmask="'alias': 'numeric'"/>
                        </div>
                    </div>
                {% endif %}
                {% if SETTING.s(REQUEST.vs(0) ~ '_stock', '1') %}
                    <div class="col-xs-4">
                        <div class="form-group">
                            <label for="products_stock">{% lang products_stock = 'Tồn kho' %}</label>
                            <input type="text" class="form-control" id="products_stock" name="products_stock" placeholder="" value="{{ data.getStock }}" data-inputmask="'alias': 'numeric'"/>
                        </div>
                    </div>
                {% endif %}
                </div>
                <div class="form-group">
                    <label for="products_title_tag">{% lang products_title_tag = 'Tag tiêu đề' %}</label>
                    <input type="text" class="form-control" id="products_title_tag" name="products_title_tag" placeholder="" value="{{ data.getTitleTag }}"/>
                </div>
                <div class="form-group">
                    <label for="products_keyword">{% lang products_keyword = 'Từ khóa' %}</label>
                    <input type="text" class="form-control" id="products_keyword" name="products_keyword" placeholder="" value="{{ data.getKeyword }}"/>
                </div>
                <div class="form-group">
                    <label for="products_description">{% lang products_description = 'Mô tả' %}</label>
                    <textarea rows="3" class="form-control" id="products_description" name="products_description" placeholder="">{{ data.getDescription }}</textarea>
                </div>
                <div class="row">
                    <div class="col-xs-4"><label>{% lang products_status = 'Trạng thái' %}</label>
                        <div class="checkbox">
                            <input type="hidden" name="products_status" value="0">
                            <input type="checkbox" id="products_status" name="products_status" class="minimal" value="1" {% if not data or data.getStatus %} checked {% endif %}> {% lang products_active = 'Kích hoạt' %}
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.box-body -->
            {% if data.getId %}<input type="hidden" id="products_id" name="products_id" value="{{ data.getId }}" />{% endif %}
            {% if categoryData.getId %}<input type="hidden" id="category_data_id" name="category_data_id" value="{{ categoryData.getId }}" />{% endif %}
            <div class="box-footer">
                <button type="submit" class="btn btn-primary">{% lang products_save = 'Lưu' %}</button>
                <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL }}'">{% lang products_cancel = 'Bỏ qua' %}</button>
            </div>
            <!-- /.box-footer-->
        </form>
    </div>
    <!-- /.box -->
    </hasperm>
</div>
{% endperm %}
{% endblock body %}
{% block custom_js %}
{% include 'Tag/taginput_js.tpl' %}
{% include 'partials/rte.tpl' %}
{% include 'partials/filer.tpl' %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'partials/confirm.tpl' %}
{% if not edit %}
{% include 'partials/slug.tpl' %}
{% endif %}

{% endblock custom_js %}
