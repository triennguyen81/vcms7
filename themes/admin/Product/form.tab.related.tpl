<style type="text/css">
.product-item {
    margin: 10px 0;
}
.product-item-border {
    border: 1px solid #ccc;
    padding: 5px 20px 5px 5px;
    background-color: #f7f7f7;
    height: 103px;
}
.product-item-title {
    display: block;
    height: 20px;
    overflow: hidden;
    line-height: 18px;
}
</style>
<div id="product_related" class="tab-pane">
    <div class="row">
        <div class="col-md-12 form-group">
            <div class="pull-right">
                <button data-url="{{ MODULE_URL }}related/{{ product.getId?'edit/'~product.getId:'new' }}" data-toggle="modal" data-target="#modal-ajax" type="button" class="add-related-product btn btn-info">{% lang product_add_related = "Thêm sản phẩm" %}</button>
            </div>
        </div>
    </div>
    <div id="related-product-items" class="row connected-related">
        {% include 'Product/form.tab.option.inputtype.tpl' %}
        {% include 'Product/form.tab.option.template.tpl' %}
        {% set items = product.getRelatedProducts %}
        {% include 'Product/related.items.tpl' %}
    </div>
    <div class="row">
        <div class="col-md-12 form-group">
            <div class="pull-right">
                <button data-url="{{ MODULE_URL }}related/{{ product.getId?'edit/'~product.getId:'new' }}" data-toggle="modal" data-target="#modal-ajax" type="button" class="add-related-product btn btn-info">{% lang product_add_related = "Thêm sản phẩm" %}</button>
            </div>
        </div>
    </div>
</div>
