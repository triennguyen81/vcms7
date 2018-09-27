<div id="shipping-info" class="tab-pane active">
    <div class="row">
        <div class="form-group col-md-6">
            <div class="row">
                <div class="col-md-6">
                    <label for="shipping-title">{% lang shipping_title = 'Tên sản phẩm' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="form-control inputSlug" id="shipping-title" name="title" placeholder="" value="{{ shipping.getTitle }}">
                    <p class="help-block">{% lang shipping_title_help = 'Ví dụ: Macbook Pro Retina - Mid 2016' %}.</p>
                </div>
                <div class="form-group col-md-6{% if ERRORS['sku'] is not empty %} has-error{% endif %}">
                    <label for="shipping-sku">{% lang shipping_code = 'Mã sản phẩm' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="form-control" id="shipping-sku" name="sku" placeholder="" value="{{ shipping.getSku }}">
                    <p class="help-block">{% lang shipping_code_help = 'Dùng cho việc tra cứu mã sản phẩm nhanh trong kho. Ví dụ: MPR2016' %}.</p>
                </div>
                {% if SETTING.s(REQUEST.vs(0) ~ '_price', '1') %}
                <div class="form-group col-md-6">
                    <label for="shipping-price">{% lang shipping_price = 'Giá bán' %}</label>
                    <div class="input-group">
                        <input type="text" class="form-control vsnumber" id="shipping-price" name="price" placeholder="" value="{{ shipping.getPrice }}" style="text-align: right;" />
                        <span class="input-group-addon">{% lang shipping_currency_default = 'đ' %}</span>
                    </div>
                </div>
                {% endif %}
                {% if SETTING.s(REQUEST.vs(0) ~ '_special_price', '1') %}
                <div class="form-group col-md-6">
                    <label for="shipping-special_price">{% lang shipping_special_price = 'Giá khuyến mãi/đặc biệt' %}</label>
                    <div class="input-group">
                        <input type="text" class="form-control vsnumber" id="shipping-special_price" name="special_price" placeholder="" value="{{ shipping.getSpecialPrice }}" style="text-align: right;" />
                        <span class="input-group-addon">{% lang shipping_currency_default = 'đ' %}</span>
                    </div>
                </div>
                <div class="form-group col-md-6">
                    <label for="shipping-special_from">{% lang shipping_from_date = 'Từ ngày' %}</label>
                    <div class="input-group">
                        <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <input id="shipping-special_from" type="text" value="{{ shipping.specialFrom }}" name="special_from" readonly class="form-control special-picker" />
                    </div>
                </div>
                <div class="form-group col-md-6">
                    <label for="shipping-special_to">{% lang shipping_to_date = 'Đến ngày' %}</label>
                    <div class="input-group">
                        <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <input id="shipping-special_to" type="text" value="{{ shipping.specialTo }}" name="special_to" readonly class="form-control special-picker" />
                    </div>
                </div>
                {% endif %}
                {% if SETTING.s('shipping_use_user_group_price', 0)==1 %}
                <div class="form-group col-md-6">
                    <label for="user-group_price">{% lang shipping_user_group_price = 'Giá thành viên' %}</label>
                    <div class="input-group">
                        <input type="hidden" name="user_group_price[id]" value="{{ shipping.userGroupPrice.getId }}" />
                        <input id="user-group_price" type="text" class="form-control vsnumber" name="user_group_price[price]" placeholder="" value="{{ shipping.userGroupPrice.getPrice }}" style="text-align: right;" />
                        <span class="input-group-addon">{% lang shipping_currency_default = 'đ' %}</span>
                    </div>
                    <p class="help-block">{% lang shipping_user_group_price_hint = 'Giá ưu đãi dành cho thành viên' %}.</p>
                </div>
                {% endif %}
                <div class="form-group col-md-6">
                    <label>{% lang shipping_status = 'Trạng thái' %}</label>
                    <div class="radio">
                        <label class="no-padding">
                            <input type="radio" name="status" value="1"{{ shipping.getStatus or shipping.getStatus is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = 'Kích hoạt' %}
                        </label>
                    </div>
                    <div class="radio">
                        <label class="no-padding">
                            <input type="radio" name="status" value="0"{{ shipping.getStatus is defined and shipping.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = 'Vô hiệu hóa' %}
                        </label>
                    </div>
                </div>
                {% if SETTING.s(REQUEST.vs(0)~'_use_tier_price', 0) %}
                    {% include 'Shipping/TierPrice/form.tpl' %}
                {% endif %}
            </div>
        </div>
        <div class="col-md-6">
            <label>{% lang shipping_areas = 'Khu vực' %}</label>
            {% set data = shipping %}
            {% include 'Location/Area/checklist.tpl' %}
        </div>
    </div>
</div><!-- #shipping_content -->
