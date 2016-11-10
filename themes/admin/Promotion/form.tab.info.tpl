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
            <select id="promotion-value-type" name="promotions_value_type" class="form-control">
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
                <div class="form-group col-md-6" id="coupon-code-type">
                    <label>{% lang promotion_coupon_code_type = 'Loại mã khuyến mãi' %}</label>
                    <select class="form-control" name="promotion_coupon_codes_type" id="promotion-coupon-code-type">
                        {% for value,text in constant("VSPromotionCouponCodeType::TYPE") %}
                        <option value="{{ value }}">{{ LANG.t('promotion_coupon_code_type_'~value, text) }}</option>
                        {% endfor %}
                    </select>
                </div>
            </div>
        </div>
        <div class="col-md-6" id="coupon-code">
            <div class="row">
                <div class="form-group">
                    <div class="col-md-12">
                        <label>{% lang promotion_coupon_code = "Mã khuyến mãi" %}</label>
                    </div>
                    <div class="col-md-6">
                        <div id="code-container">
                            <input class="form-control" id="promotion-coupon-code" type="text" name="promotion_coupon_code" value="" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <button id="generate-btn" type="button" class="btn btn-info">{% lang promotion_coupon_code_generate_btn = "Tạo mã" %}</button>
                    </div>
                    <div class="col-md-12">
                        <p class="help-block">{% lang promotion_coupon_code_hint = "Bấm nút tạo mã ngẫu nhiên hoặc nhập vào mã theo ý bạn" %}.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="members-products">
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
