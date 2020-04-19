{% if SETTING.s(REQUEST.vs(0) ~ '_has_related_product',0) %}
<div id="product_related" class="tab-pane">
    <div class="row">
        <div class="col-md-12 form-group">
            <div class="pull-right">
                <button data-url="{{ MODULE_URL }}selectList&productContainerId=related-product-items" data-toggle="modal" data-target="#modal-ajax" type="button" class="add-products btn btn-info"><i class="fa fa-plus"></i> {% lang product_add_related = 'Thêm sản phẩm' %}</button>
            </div>
        </div>
    </div>
    <div id="related-product-items" class="row connected-related">
        {% set items = product.getRelatedProducts %}
        {% if product.getId %}{% set objectId = product.getId %}{% endif %}
        {% include 'Product/list.products.tpl' %}
    </div>
    <div class="row">
        <div class="col-md-12 form-group">
            <div class="pull-right">
                <button data-url="{{ MODULE_URL }}selectList&productContainerId=related-product-items" data-toggle="modal" data-target="#modal-ajax" type="button" class="add-products btn btn-info"><i class="fa fa-plus"></i> {% lang product_add_related = 'Thêm sản phẩm' %}</button>
            </div>
        </div>
    </div>
</div>
{% endif %}
