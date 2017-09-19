<div id="info" class="tab-pane active">
    <div class="row">
        <div class="col-md-6">
            <!--md-6 title-->
            <div class="form-group">
                <label for="promotions_title">{% lang promotion_title = 'Tiêu đề' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                <input type="text" class="inputSlug form-control" id="promotions_title" name="title" placeholder="{% lang noedit promotion_title_placeholder = 'Nhập vào tên chương trình' %}" value="{{ promotion.getTitle }}">
                <p class="help-block">{% lang promotion_title_help = "Ví dụ: Chương trình khuyến mãi 25% Noel 2016" %}.</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="row picker-container">
                <div class="form-group col-md-6">
                    <label>{% lang promotion_start_day = "Thời gian bắt đầu" %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                    <div class="input-group">
                        <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <input {% if promotion is defined %}value="{{ promotion.getStart|date('d/m/Y') }}" {% endif %}type="text" name="start_date" class="datepicker form-control" placeholder="{{ SETTING.s('datetime_date_format'," dd/mm/yyyy ") }}" />
                    </div>
                </div>
                <div class="form-group col-md-6">
                    <label>{% lang promotion_end_day = "Thời gian kết thúc" %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                    <div class="input-group">
                        <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <input {% if promotion is defined %}value="{{ promotion.getEnd|date('d/m/Y') }}" {% endif %}type="text" name="end_date" class="datepicker form-control" placeholder="{{ SETTING.s('datetime_date_format'," dd/mm/yyyy ") }}" />
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="form-group col-md-6">
                    <div class="input-group bootstrap-timepicker timepicker">
                        <div class="input-group-addon">
                            <i class="fa fa-clock-o"></i>
                        </div>
                        <input {% if promotion.getId %}value="{{ promotion.getStart|date('H:i') }}" {% endif %}type="text" name="start_time" class="timepicker form-control" />
                    </div>
                </div>
                <div class="form-group col-md-6">
                    <div class="input-group bootstrap-timepicker timepicker">
                        <div class="input-group-addon">
                            <i class="fa fa-clock-o"></i>
                        </div>
                        <input {% if promotion.getId %}value="{{ promotion.getEnd|date('H:i') }}" {% endif %}type="text" name="end_time" class="timepicker form-control" />
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="form-group col-md-3">
            <label>{% lang promotion_min_value='Giá trị thấp nhất' %}</label>
            <div class="input-group">
                <input type="text" value="{{ promotion.getMinValue }}" name="min_value" class="vsnumber form-control">
                <span class="input-group-addon" >{% lang product_currency_default = 'đ' %}</span>
            </div>
            <p class="help-block">{% lang promotion_min_value_help = "Giá trị thấp nhất áp dụng chương trình" %}.</p>
        </div>
        <div class="col-md-3 form-group">
            <label>{% lang promotion_value_type = "Loại giá trị" %}</label>
            <select id="promotion-value-type" name="value_type" class="form-control"{% if promotion.getId %} disabled{% endif %}>
                {% for value,text in constant("VSPromotionValueType::TYPE") %}
                <option value="{{ value }}"{% if value==promotion.getValueType %} selected{% endif %}>{{ LANG.t('promotion_value_type_'~value,text) }}</option>
                {% endfor %}
            </select>
        </div>
        <div class="form-group col-md-3">
            <label id="label-value">{% lang promotion_value='Giá trị khuyến mãi' %}</label>
            <div class="input-group">
                <input type="text" value="{{ promotion.getValue }}" name="value" class="form-control">
                <span id="unit" class="input-group-addon">
                    {% if promotion.getValueType == constant("VSPromotionValueType::FIXED") %}{% lang promotion_value_type_fixed = 'đ' %}
                    {% else %}{% lang promotion_value_type_percent = '%' %}{% endif %}
                </span>
            </div>
        </div>
        <div class="form-group col-md-3">
            <label>{% lang promotion_status = 'Trạng thái' %}</label>
            <div class="checkbox">
                <input type="hidden" name="status" value="0">
                <input type="checkbox" name="status" class="minimal" value="1" {{ promotion is defined and promotion.getStatus == 0  ? '' : ' checked' }}> {% lang promotion_active = 'Kích hoạt' %}
            </div>
        </div>
    </div>
    <div class="row">
        <div class="form-group col-md-3">
            <label>{% lang promotion_type = 'Loại khuyến mãi' %}</label>
            <select id="promotion-type" class="form-control" name="type"{{ promotion.getId ? ' disabled' }}>
                {% for value,text in constant("VSPromotionType::TYPE") %}
                {% if SETTING.s('promotion_enable_type_'~value, 1) %}
                <option value="{{ value }}"{% if promotion.getType==value %} selected{% endif %}>{{ LANG.t('promotion_type_'~value,text) }}</option>
                {% endif %}
                {% endfor %}
            </select>
        </div>
        <div class="form-group col-md-3" id="coupon-code-type"{% if promotion.getType != constant("VSPromotionType::COUPON_CODE") and promotion is defined %} style="display:none;"{% endif %}>
            <label>{% lang promotion_coupon_code_type = 'Loại mã khuyến mãi' %}</label>
            <select class="form-control" name="coupon_code[type]" id="promotion-coupon-code-type"{{ promotion.getId ? ' disabled' }}>
                {% for value, text in constant("VSPromotionCouponCodeType::TYPE") %}
                    <option value="{{ value }}"{{ promotion.typeEntity.getType == value or (promotion.typeEntity.getType is empty and constant("VSPromotionCouponCodeType::MULTI_CODE") == value and promotion is defined) ? ' selected=""'}}>{{ LANG.t('promotion_coupon_code_type_'~value, text) }}</option>
                {% endfor %}
            </select>
        </div>
        <div class="col-md-6 form-group" id="coupon-code"{{ promotion.getType != constant("VSPromotionType::COUPON_CODE") and promotion is defined ? ' style="display:none;"' }}>
            <div class="row">
                <div class="col-md-12">
                    <label>{% lang promotion_coupon_code = "Mã khuyến mãi" %}</label>
                </div>
                <div class="col-md-6">
                    <div id="code-container">
                        {% if (promotion.typeEntity.getType is not empty and promotion.typeEntity.getType != constant("VSPromotionCouponCodeType::MULTI_CODE")) or promotion is not defined %}
                            <input{{ promotion.getId ? ' disabled' }} class="form-control" id="promotion-coupon-code" type="text" name="coupon_code[code]" value="{{ promotion.getId ? promotion.typeEntity.getCode:REQUEST.post('coupon_code')['code'] }}" />
                        {% endif %}
                        <div id="multi-code" class="input-group"{{ (promotion.typeEntity.getType is not empty and promotion.typeEntity.getType != constant("VSPromotionCouponCodeType::MULTI_CODE")) or promotion is not defined ? ' style="display: none;"' }}>
                            <span class="input-group-addon">{% lang global_amount = 'Số lượng' %}</span>
                            <input data-coupon-code-id="{{ promotion.typeEntity.getId }}" value="0" name="coupon_code[amount]" type="number" class="form-control" style="text-align: right;" />
                        </div><!-- #multi-code -->
                    </div><!-- #code-container -->
                </div>
                {% if not promotion.getId %}
                    <div class="col-md-3">
                        <button id="generate-btn" type="button" class="btn btn-info">{% lang promotion_coupon_code_generate_btn = "Tạo mã" %}</button>
                    </div>
                    <div class="col-md-12">
                        <p id="generate-code-hb" class="help-block">{% lang promotion_coupon_code_hint = "Bấm nút tạo mã ngẫu nhiên hoặc nhập vào mã theo ý bạn" %}.</p>
                    </div>
                {% endif %}
                    <div class="col-md-12">
                        <p id="multi-code-hb" class="help-block"{{ (promotion.typeEntity.getType is not empty and promotion.typeEntity.getType != constant("VSPromotionCouponCodeType::MULTI_CODE")) or promotion is not defined ? ' style="display: none;"' }}>{% lang promotion_coupon_multi_code_hint = "Nhập số lượng mã cần tạo" %}.</p>
                    </div>
            </div>
        </div>
        {% if SETTING.s('promotion_coupon_code_public_limit_quantity', 0) %}
        <div class="col-md-3 form-group" id="coupon-code-limit-container"{% if promotion.getType != constant("VSPromotionType::COUPON_CODE") or promotion.typeEntity.getType == constant("VSPromotionCouponCodeType::PRIVATE_CODE") %} style="display: none;"{% endif %}>
            <label>{% lang promotion_coupon_code_public_limit = "Số lượng sử dụng tối đa" %}</label>
            <input id="coupon-code-limit" data-coupon-code-id="{{ promotion.typeEntity.getId }}" value="{{ promotion.typeEntity.getType != constant("VSPromotionCouponCodeType::MULTI_CODE") ? promotion.typeEntity.getLimit : 0 }}" name="coupon_code[limit]" type="number" class="form-control" style="text-align: right;" />
            <p class="help-block">{% lang promotion_coupon_code_public_limit_help = "Để trống hoặc giá trị 0 nếu không giới hạn" %}.</p>
        </div>
        {% endif %}
        <div class="buying-quantity col-md-3 form-group" {% if promotion.getType != constant("VSPromotionType::QUANTITY") %} style="display: none;"{% endif %}>
            <label>{% lang promotion_buying_quantity = "Mua với số lượng" %}</label>
            <input id="buying-quantity" value="{{ promotion.typeEntity.getQuantity }}" name="quantity[quantity]" type="number" class="form-control" style="text-align: right;"{{ promotion.getId?' disabled':'' }} />
            <p class="help-block">{% lang promotion_buying_quantity_help = "Để trống hoặc giá trị 0 nếu không giới hạn" %}.</p>
        </div>
        <div class="buying-quantity col-md-3 form-group" {% if promotion.getType != constant("VSPromotionType::QUANTITY") and promotion.getType != constant("VSPromotionType::PRODUCT_GROUP") %} style="display: none;"{% endif %}>
            <label>{% lang promotion_buying_quantity_type = "Loại giảm giá" %}</label>
            <select id="quantity-type" name="quantity[type]" class="form-control" style="width: 100%"{{ promotion.getId?' disabled':'' }}>
                {#<option value="1"{{ promotion.typeEntity.getType==1?' selected':'' }}>Giảm trên mỗi (n)</option>
                <option value="2"{{ promotion.typeEntity.getType==2?' selected':'' }}>Giảm sản phẩm thứ (n) trên mỗi (n)</option>#}
            {% for value, text in constant("VSPromotionQuantityType::TYPE") %}
                <option value="{{ value }}"{{ promotion.typeEntity.getType == value ? ' selected=""' }}>{{ LANG.t('promotion_quantity_type_' ~ value, text) }}</option>
            {% endfor %}
            </select>
        </div>
    </div>
    <div class="row" id="members-products"{{ promotion.getType == constant("VSPromotionType::USE_COIN") and promotion is defined ? ' style="display:none;"' }}>
        <div class="col-md-12">
            <div class="row" id="members"{{ promotion.getId and (promotion.getType != constant("VSPromotionType::COUPON_CODE") or promotion.typeEntity.getType != constant("VSPromotionCouponCodeType::PRIVATE_CODE")) ? ' style="display:none;"' }}>
                <div class="col-md-3 form-group">
                    <label>{% lang promotion_applying_users = "Thành viên nhận ưu đãi" %}</label>
                </div>
                <div class="col-md-9">
                    <button id="add-users" data-url="{{ BASE_URL }}user/selectList&containerId=user-list" data-toggle="modal" data-target="#modal-ajax" type="button" class="btn btn-info">{% lang promotion_choose_user_btn = "Chọn thành viên" %}</button>
                </div>
                <div class="col-md-12" id="user-list">
                    {% if promotion.getId %}
                        {% set items = promotion.users %}
                        {% set objectId = promotion.getId %}
                    {% else %}
                        {% set items = users %}
                    {% endif %}
                    {% include 'User/list.users.tpl' %}
                </div>
            </div>
            {% if (promotion.typeEntity.getType is not empty and promotion.typeEntity.getType != constant("VSPromotionCouponCodeType::MULTI_CODE")) or promotion is not defined or promotion.typeEntity is empty %}
            <div class="row" id="products">
                <div class="col-md-3 form-group">
                    <label>{% lang promotion_applying_products = "Sản phẩm áp dụng chương trình" %}</label>
                </div>
                <div class="col-md-9">
                    <button id="add-products" data-url="{{ BASE_URL }}product/selectList&containerId=product-list" data-toggle="modal" data-target="#modal-ajax" type="button" class="btn btn-info">{% lang promotion_choose_product_btn = "Chọn sản phẩm" %}</button>
                </div>
                <div class="col-md-12" id="product-list">
                    {% set productQuantity = 0 %}
                    {% set selectProduct = 0 %}
                    {% set selectProductLabel = LANG.t('promotion_discount', 'Giảm giá') %}
                    {% set productQuantityLabel = LANG.t('promotion_buying_quantity', 'Mua với số lượng') %}
                    {% if promotion.getId %}
                        {% set items = promotion.products %}
                        {% set productQuantity = promotion.productsQuantities %}
                        {% set objectId = promotion.getId %}
                    {% else %}
                        {% set items = products %}
                    {% endif %}
                    {% if discountProduct %}
                        {% set selectProduct = discountProduct.getId %}
                    {% endif %}
                    {% include 'Product/list.products.tpl' %}
                </div>
            </div><!-- #products -->
            {% endif %}
        </div><!-- .col-md-12 -->
    </div>
</div><!-- #info -->