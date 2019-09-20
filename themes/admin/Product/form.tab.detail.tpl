<div id="product-info" class="tab-pane active">
    <div class="row">
        <div class="form-group col-md-6">
            <label for="product-title">{% lang product_title = 'Tên sản phẩm' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
            <input type="text" class="form-control inputSlug" id="product-title" name="title" placeholder="" value="{{ product.getTitle|raw }}">
            <p class="help-block">{% lang product_title_help = 'Ví dụ: Macbook Pro Retina - Mid 2016' %}.</p>
        </div>
        <div class="form-group col-md-6{% if ERRORS['sku'] is not empty %} has-error{% endif %}">
            <label for="product-sku">{% lang product_code = 'Mã sản phẩm' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
            <input type="text" class="form-control" id="product-sku" name="sku" placeholder="" value="{{ product.getSku }}">
            <p class="help-block">{% lang product_code_help = 'Dùng cho việc tra cứu mã sản phẩm nhanh trong kho. Ví dụ: MPR2016' %}.</p>
        </div>
    </div>
    <div class="row special-container">
    {% if SETTING.s(REQUEST.vs(0) ~ '_price', '1') %}
        <div class="form-group col-md-3">
            <label for="product-price">{% lang product_price = 'Giá bán' %}</label>
            <div class="input-group">
                <input type="text" class="form-control vsprice vsnumber" id="product-price" name="price" placeholder="" value="{{ product.getPrice }}" style="text-align: right;" />
                <span class="input-group-addon">{% lang product_currency_default = 'đ' %}</span>
            </div>
        </div>
    {% endif %}
    {% if SETTING.s(REQUEST.vs(0) ~ '_special_price', '1') %}
        <div class="form-group col-md-3">
            <label for="product-special_price">{% lang product_special_price = 'Giá khuyến mãi/đặc biệt' %}</label>
            <div class="input-group">
                <input type="text" class="form-control vsprice vsnumber" id="product-special_price" name="special_price" placeholder="" value="{{ product.getSpecialPrice }}" style="text-align: right;" />
                <span class="input-group-addon">{% lang product_currency_default = 'đ' %}</span>
            </div>
        </div>
        <div class="form-group col-md-3">
            <label for="product-special_from">{% lang product_from_date = 'Từ ngày' %}</label>
            <div class="input-group">
                <div class="input-group-addon">
                    <i class="fa fa-calendar"></i>
                </div>
                <input id="product-special_from" type="text" value="{{ product.specialFrom }}" name="special_from" readonly class="form-control daterange-picker" />
            </div>
        </div>
        <div class="form-group col-md-3">
            <label for="product-special_to">{% lang product_to_date = 'Đến ngày' %}</label>
            <div class="input-group">
                <div class="input-group-addon">
                    <i class="fa fa-calendar"></i>
                </div>
                <input id="product-special_to" type="text" value="{{ product.specialTo }}" name="special_to" readonly class="form-control daterange-picker" />
            </div>
        </div>
    {% endif %}
    {% if SETTING.s(REQUEST.vs(0) ~ '_unit', 0) %}
        <div class="form-group col-md-3">
            <label for="product-unit">{% lang product_unit = 'Đơn vị tính' %}</label>
            <select name="unit" id="product-unit" style="width: 100%" class="product-unit">
                <option value="{{ product.unit.getId }}">{{ product.unit.getTitle }}</option>
            </select>
            <p class="help-block">{% lang product_unit_help = 'Nhập tên đơn vị và chọn từ danh sách hoặc tạo đơn vị mới bằng phím ENTER sau khi nhập tên đơn vị.' %}</p>
        </div>
    {% endif %}
    </div><!-- .row -->
    <div class="row">
        <div class="col-md-6">
            <div class="row picker-container">
                {% if SETTING.s('product_new_tracking',0)==1 %}
                <div class="col-md-6">
                    <label for="product-new_from">{% lang product_new_from = 'Mới từ ngày' %}</label>
                    <div class="input-group">
                        <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <input id="product-new_from" type="text" value="{{ product.newFrom }}" name="new_from" readonly class="form-control daterange-picker" />
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="product-new_to">{% lang product_new_to = 'Đến ngày' %}</label>
                    <div class="input-group">
                        <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <input id="product-new_to" type="text" value="{{ product.newTo }}" name="new_to" readonly class="form-control daterange-picker" />
                    </div>
                </div>
                <div class="col-md-12">
                    <p class="help-block">{% lang product_new_help = 'Ngày để xác định sản phẩm là sản phẩm mới' %}.</p>
                </div>
                {% endif %}
                {% if SETTING.s('product_use_user_group_price', 0)==1 %}
                    <div class="form-group col-md-6">
                        <label for="user-group_price">{% lang product_user_group_price = 'Giá thành viên' %}</label>
                        <div class="input-group">
                            <input type="hidden" name="user_group_price[id]" value="{{ product.userGroupPrice.getId }}" />
                            <input id="user-group_price" type="text" class="form-control vsprice vsnumber" name="user_group_price[price]" placeholder="" value="{{ product.userGroupPrice.getPrice }}" style="text-align: right;" />
                            <span class="input-group-addon">{% lang product_currency_default = 'đ' %}</span>
                        </div>
                        <p class="help-block">{% lang product_user_group_price_hint = 'Giá ưu đãi dành cho thành viên' %}.</p>
                    </div>
                {% endif %}
                {% if SETTING.s(REQUEST.vs(0) ~ '_visibility', '1') %}
                    <div class="form-group col-md-6">
                        <label for="product-visibility">{% lang product_visibility = 'Hiển thị' %}</label>
                        <select id="product-visibility" name="visibility" class="form-control">
                            {% for key, visibilityType in constant('VSProductVisibility::TYPE') %}
                            <option value="{{ key }}"{% if (product and product.getVisibility == key) or (not product and loop.index==1) %} selected{% endif %}>{{ LANG.t('product_visibility_'~key, visibilityType) }}</option>
                            {% endfor %}
                        </select>
                        <p class="help-block">{% lang product_visibility_help = 'Khu vực hiển thị sản phẩm' %}.</p>
                    </div>
                {% else %}
                    <input type="hidden" name="visibility" value="{{ constant('VSProductVisibility::CATALOG_SEARCH') }}" />
                {% endif %}
                <div class="form-group col-md-6">
                    <label>{% lang product_status = 'Trạng thái' %}</label>
                    {% for status, statusText in constant('VSProductStatus::ITEMS') %}
                    <div class="radio">
                        <label class="no-padding">
                            <input type="radio" name="status" value="{{ status }}"{{ product.getStatus == status or (product.getStatus is not defined and status == constant('VSProductStatus::ENABLE'))? 'checked="checked"' }} class="minimal" /> {{ LANG.t('product_status_'~status, statusText ) }}
                        </label>
                    </div>
                    {% endfor %}
                </div>
                {% if SETTING.s('product_has_cost', 0) == 1 and ADMIN.hasPermission('product/view/cost') %}
                <div class="form-group col-md-6">
                    <label for="product-cost">{% lang product_cost = 'Giá gốc' %}</label>
                    <div class="input-group">
                        <input type="text" class="vsnumber vsprice form-control" id="product-cost" name="cost" placeholder="" value="{{ product.getCost }}" />
                        <span class="input-group-addon">{% lang product_currency_default = 'đ' %}</span>
                    </div>
                    <p class="help-block">{% lang product_cost_help = 'Giá nhập hoặc giá mua' %}.</p>
                </div>
                {% endif %}
                {% if SETTING.s('product_quantity_tracking',0) == 1 %}
                <div class="form-group col-md-6">
                    <label for="product-quantity">{% lang product_quantity = 'Số lượng' %}</label>
                    <input type="text" data-v-min="0" data-v-max="1000000000000" class="vsnumber form-control" id="product-quantity" name="quantity" placeholder="" value="{{ product.getQuantity }}" />
                    <p class="help-block">{% lang product_quantity_help = 'Số lượng trong kho' %}.</p>
                </div>
                {% endif %}
                {% if SETTING.s('product_weight_tracking',0) == 1 %}
                <div class="form-group col-md-6">
                    <label for="product-weight">{% lang product_weight = 'Khối lượng' %}</label>
                    <input{% if not hasWeight %} disabled{% endif %} id="product-weight" name="weight" type="text" class="vsnumber form-control" value="{{ product.getWeight }}" />
                </div>
                <div class="form-group col-md-6">
                    <label for="product-has_weight">&nbsp;</label>
                    <select{% if product.getId %} disabled{% endif %} id="product-has_weight" name="has_weight" class="form-control">
                        <option value="1">{% lang product_has_weight = 'Sản phẩm có khối lượng' %}</option>
                        {% if SETTING.s('product_type_'~constant("VSProductType::VIRTUAL"),0)==1 %}<option value="0"{% if not hasWeight %} selected{% endif%}>{% lang product_no_weight = 'Sản phẩm không khối lượng' %}</option>{% endif %}
                    </select>
                </div>
                {% endif %}
                {% if SETTING.s(REQUEST.vs(0)~'_use_location', 0) %}
                <div class="col-md-12">
                    {% set location = product.getLocation %}
                    {% include 'Location/parent.input.tpl' %}
                </div>
                {% endif %}
                {% if SETTING.s(REQUEST.vs(0)~'_use_tier_price', 0) %}
                    {% include 'Product/TierPrice/form.tpl' %}
                {% endif %}
            </div>
        </div>
        {% if SETTING.s(REQUEST.vs(0) ~ '_show_categories', 1) %}
            <div class="form-group col-md-6">
                <label>{% lang product_categories_id = 'Danh mục' %}</label>
                {% set categoryPrefix = 'products_' %}
                {% set data = product %}
                {% include 'Category/checklist.tpl' %}
            </div>
        {% endif %}
        {% if SETTING.s(REQUEST.vs(0) ~ '_show_tags', 0) %}
            <div class="col-md-6">
                {% taginput product = product.getId %}
            </div>
        {% endif %}
    </div>
</div><!-- #product_content -->
