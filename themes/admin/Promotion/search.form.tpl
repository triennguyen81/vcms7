<form action="{{ MODULE_URL }}" method="post">
<div class="picker-container pull-right col-md-11">
    <div class="row">
        <div class="col-md-4">
            <input name="title" type="text" class="form-control"
            placeholder="{% lang noedit promotion_search_title_placeholder = 'Nhập vào tiêu đề' %}" value="{{ REQUEST.get('title') }}" />
        </div>
        <div class="col-md-2">
            <select id="search-type" name="type" class="form-control vs-select">
                <option value="0">{% lang promotion_type = 'Loại chương trình' %}</option>
                {% for value,text in constant("VSPromotionType::TYPE") %}
                {% if SETTING.s('promotion_enable_type_'~value, 1) %}
                <option value="{{ value }}"{% if promotion.getType==value %} selected{% endif %}>{{ LANG.t('promotion_type_'~value,text) }}</option>
                {% endif %}
                {% endfor %}
            </select>
        </div>
        <div class="col-md-2">
            <div class="input-group">
                <div class="input-group-addon">
                    <i class="fa fa-calendar"></i>
                </div>
                <input readonly name="from" type="text" class="form-control daterange-picker" value="{{ REQUEST.get('from') }}"/>
            </div>
        </div>
        <div class="col-md-2">
            <div class="input-group">
                <div class="input-group-addon">
                    <i class="fa fa-calendar"></i>
                </div>
                <input readonly name="to" type="text" class="form-control daterange-picker" value="{{ REQUEST.get('to') }}"/>
            </div>
        </div>
        <div class="col-md-2 text-right">
            <div class="btn-group">
                <button type="submit" class="btn btn-primary">
                {% lang promotion_btn_filter = 'Lọc' %}
                </button>
                <button id="btn-filter-more" type="button" class="btn btn-default">
                {% lang promotion_btn_filter_more = 'Thêm' %}
                </button>
            </div>
        </div>
    </div>
    <div class="row" id="advanced-filter" style="display: none;">
        <div class="col-md-3">
            <label>{% lang promotion_coupon_code = 'Mã khuyến mãi' %}</label>
            <input name="coupon_code" type="text" class="form-control" placeholder="{% lang noedit promotion_search_coupon_code_placeholder = 'Nhập vào mã khuyến mãi' %}"/>
        </div>
        <div class="col-md-3">
            <label>{% lang promotion_coupon_code_type = 'Loại mã' %}</label>
            <select name="coupon_code_type" class="vs-select" style="width: 100%;">
                <option value="0">{% lang noedit global_all = 'Tất cả' %}</option>
                {% for value, text in constant("VSPromotionCouponCodeType::TYPE") %}
                <option value="{{ value }}">{{ LANG.t('promotion_coupon_code_type_'~value, text) }}</option>
                {% endfor %}
            </select>
        </div>
        <div class="col-md-3">
            <label>{% lang promotion_value_type = 'Loại giá trị' %}</label>
            <select name="value_type" class="vs-select" style="width: 100%;">
                <option value="0">{% lang noedit global_all = 'Tất cả' %}</option>
                {% for value,text in constant("VSPromotionValueType::TYPE") %}
                <option value="{{ value }}">{{ LANG.t('promotion_value_type_'~value,text) }}</option>
                {% endfor %}
            </select>
        </div>
        <div class="col-md-3">
            <label>{% lang promotion_value = 'Giá trị' %}</label>
            <input name="value" type="number" class="form-control" placeholder="{% lang noedit promotion_search_value_placeholder = 'Nhập vào giá trị' %}" />
        </div>
    </div>
</div>
</form>
