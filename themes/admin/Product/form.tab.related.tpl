{% if SETTING.s(REQUEST.vs(0) ~ '_has_related_product',0) %}
{% include 'Product/list.products.css.tpl' %}
<div id="product_related" class="tab-pane">
    <div class="row">
        <div class="col-md-12 form-group">
            <div class="pull-right">
                <button data-url="{{ MODULE_URL }}related/{{ product.getId?'edit/'~product.getId:'new' }}" data-toggle="modal" data-target="#modal-ajax" type="button" class="add-related-product btn btn-info">{% lang product_add_related = 'Thêm sản phẩm' %}</button>
            </div>
        </div>
    </div>
    <div id="related-product-items" class="row connected-related">
        {% set items = product.getRelatedProducts %}
        {% include 'Product/related.items.tpl' %}
    </div>
    <div class="row">
        <div class="col-md-12 form-group">
            <div class="pull-right">
                <button data-url="{{ MODULE_URL }}related/{{ product.getId?'edit/'~product.getId:'new' }}" data-toggle="modal" data-target="#modal-ajax" type="button" class="add-related-product btn btn-info">{% lang product_add_related = 'Thêm sản phẩm' %}</button>
            </div>
        </div>
    </div>
</div>
{% endif %}
