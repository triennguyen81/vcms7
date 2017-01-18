{% if SETTING.s(REQUEST.vs(0)~'_has_related_product',0) %}
<div id="article-products" class="tab-pane">
    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <label>{% lang article_related_product = "Sản phẩm liên quan" %}</label>
                <button id="add-products" data-url="{{ BASE_URL }}{{ BASE_ADMIN }}?vs=product/selectList&containerId=product-list" data-toggle="modal" data-target="#modal-ajax" type="button" class="btn btn-info">{% lang article_choose_product_btn = "Chọn sản phẩm" %}</button>
            </div>
            <div class="form-group" id="product-list">
                {% set items = data.products %}
                {% if data.getId %}{% set objectId = data.getId %}{% endif %}
                {% include 'Product/list.products.tpl' %}
            </div>
        </div>
    </div>
</div>
{% endif %}
