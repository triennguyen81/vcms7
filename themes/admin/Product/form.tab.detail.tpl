<div id="product_info" class="tab-pane active">
    <div class="row">
        <div class="form-group col-md-6">
            <label for="products_title">{% lang product_title = 'Tên sản phẩm' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
            <input type="text" class="form-control inputSlug" id="products_title" name="title" placeholder="" value="{{ product.getTitle }}">
            <p class="help-block">{% lang product_title_help = "Ví dụ: Macbook Pro Retina - Mid 2016" %}.</p>
        </div>
        <div class="form-group col-md-6{% if ERRORS['sku'] is not empty %} has-error{% endif %}">
            <label for="products_sku">{% lang product_code = 'Mã sản phẩm' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
            <input type="text" class="form-control" id="products_sku" name="sku" placeholder="" value="{{ product.getSku }}">
            <p class="help-block">{% lang product_code_help = "Dùng cho việc tra cứu mã sản phẩm nhanh trong kho. Ví dụ: MPR2016" %}.</p>
        </div>
    </div><!-- .row -->
    <div class="row picker-container">
    {% if SETTING.s(REQUEST.vs(0) ~ '_price', '1') %}
        <div class="form-group col-md-3">
            <label for="products_price">{% lang product_price = 'Giá bán' %}</label>
            <div class="input-group">
                <input type="text" class="form-control vsnumber" id="products_price" name="price" placeholder="" value="{{ product.getPrice }}" style="text-align: right;" />
                <span class="input-group-addon">{% lang product_currency_default = 'đ' %}</span>
            </div>
        </div>
    {% endif %}
    {% if SETTING.s(REQUEST.vs(0) ~ '_special_price', '1') %}
        <div class="form-group col-md-3">
            <label for="products_special_price">{% lang product_special_price = 'Giá khuyến mãi/đặc biệt' %}</label>
            <div class="input-group">
                <input type="text" class="form-control vsnumber" id="products_special_price" name="special_price" placeholder="" value="{{ product.getSpecialPrice }}" style="text-align: right;" />
                <span class="input-group-addon">{% lang product_currency_default = 'đ' %}</span>
            </div>
        </div>
        <div class="form-group col-md-3">
            <label for="products_special_from">Từ ngày</label>
            <div class="input-group">
                <div class="input-group-addon">
                    <i class="fa fa-calendar"></i>
                </div>
                <input type="text" value="{{ product.specialFrom }}" name="special_from" readonly class="form-control datepicker" />
            </div>
        </div>
        <div class="form-group col-md-3">
            <label for="products_special_to">Đến ngày</label>
            <div class="input-group">
                <div class="input-group-addon">
                    <i class="fa fa-calendar"></i>
                </div>
                <input type="text" value="{{ product.specialTo }}" name="special_to" readonly class="form-control datepicker" />
            </div>
        </div>
    {% endif %}
    </div><!-- .row -->
    <div class="row">



    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="row">
                <div class="form-group col-md-6">
                    <label>{% lang adminmenu_status = "Trạng thái" %}</label>
                    <div class="radio">
                        <label class="no-padding">
                            <input type="radio" name="status" value="1"{{ product.getStatus or product.getStatus is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = "Kích hoạt" %}
                        </label>
                    </div>
                    <div class="radio">
                        <label class="no-padding">
                            <input type="radio" name="status" value="0"{{ product.getStatus is defined and product.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = "Vô hiệu hóa" %}
                        </label>
                    </div>
                </div>
                <div class="form-group col-md-6">
                    <label for="products_visibility">{% lang product_visibility = "Hiển thị" %}</label>
                    <select name="visibility" class="form-control">
                        {% for key, visibilityType in constant('VSProductVisibility::TYPE') %}
                        <option value="{{ key }}"{% if (product and product.getVisibility == key) or (not product and loop.index==1) %} selected{% endif %}>{{ LANG.t('product_visibility_'~key, visibilityType) }}</option>
                        {% endfor %}
                    </select>
                    <p class="help-block">{% lang product_visibility_help = "Khu vực hiển thị sản phẩm" %}.</p>
                </div>
                <div class="form-group col-md-6">
                    <label for="products_sku">{% lang product_quantity = 'Số lượng' %}</label>
                    <input type="text" data-v-min="0" data-v-max="1000000000000" class="vsnumber form-control" id="products_quantity" name="quantity" placeholder="" value="{{ product.getQuantity }}" />
                    <p class="help-block">{% lang product_quantity_help = "Số lượng trong kho" %}.</p>
                </div>
                <div class="form-group col-md-6">
                    <label>{% lang product_weight = "Khối lượng" %}</label>
                    <input{% if not hasWeight %} disabled{% endif %} id="weight" name="weight" type="text" class="vsnumber form-control" value="{{ product.getWeight }}" />
                </div>
                <div class="form-group col-md-6">
                    <label>&nbsp;</label>
                    <select{% if product.getId %} disabled{% endif %} id="has-weight" name="has_weight" class="form-control">
                        <option value="1">{% lang product_has_weight = "Sản phẩm có khối lượng" %}</option>
                        {% if SETTING.s('product_type_'~constant("VSProductType::VIRTUAL"),0)==1 %}<option value="0"{% if not hasWeight %} selected{% endif%}>{% lang product_no_weight = "Sản phẩm không khối lượng" %}</option>{% endif %}
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label for="products_new_from">{% lang product_new_from = "Mới từ ngày" %}</label>
                    <div class="input-group">
                        <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <input type="text" value="{{ product.newFrom }}" name="new_from" readonly class="form-control datepicker" />
                    </div>
                </div>
                <div class="form-group col-md-6">
                    <label for="products_new_to">{% lang product_new_to = "Đến ngày" %}</label>
                    <div class="input-group">
                        <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <input type="text" value="{{ product.newTo }}" name="new_to" readonly class="form-control datepicker" />
                    </div>
                </div>
                <div class="col-md-12">
                    <p class="help-block">{% lang product_new_help = "Ngày để xác định sản phẩm là sản phẩm mới" %}.</p>
                </div>
            </div>
        </div>
        {% if SETTING.s(REQUEST.vs(0) ~ '_show_categories', 1) %}
            <div class="form-group col-md-6">
                <label>{% lang product_categories_id = 'Danh mục' %}</label>
                {% set catprefix = 'products_' %}
                {% set data = product %}
                {% include 'Category/checklist.tpl' %}
            </div>
        {% endif %}
    </div>
    <div class="row">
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
