{% if SETTING.s(REQUEST.vs(0) ~ '_use_business', 0) %}
{% include 'Business/list.businesses.css.tpl' %}
<div id="product-businesses" class="tab-pane">
    <div class="row">
        <div class="col-md-12 form-group">
            <div class="pull-right">
                <button id="add-businesses" data-url="{{ BASE_URL }}business/selectList&containerId=business-list" data-toggle="modal" data-target="#modal-ajax" type="button" class="btn btn-info">{% lang product_choose_business_btn = 'Chọn doanh nghiệp' %}</button>
            </div>
        </div>
    </div>
    <div id="business-list" class="row connected-related">
        {% set items = product.businesses %}
        {% set objectId = product.getId %}
        {% include 'Business/list.businesses.tpl' %}
    </div>
    <div class="row">
        <div class="col-md-12 form-group">
            <div class="pull-right">
                <button id="add-businesses" data-url="{{ BASE_URL }}business/selectList&containerId=business-list" data-toggle="modal" data-target="#modal-ajax" type="button" class="btn btn-info">{% lang product_choose_business_btn = 'Chọn doanh nghiệp' %}</button>
            </div>
        </div>
    </div>
</div>
{% endif %}
