<style type="text/css">
.dragable-handler {
    cursor: move;
}
</style>
<div id="product-bundle" class="tab-pane">
    <div class="row">
        <div class="col-md-12 form-group">
            <div class="pull-right">
                <button type="button" id="bundle-add-option" class="btn btn-info">{% lang product_add_bundle_option = 'Thêm tuỳ chọn' %}</button>
            </div>
        </div>
    </div>
    <div class="option-draggable connected-option">
        {% include 'Product/Bundle/bundle.option.template.tpl' %}
        {% if product.getId %}
        {% include 'Product/Bundle/bundle.option.saved.tpl' %}
        {% else %}
        {% include 'Product/Bundle/bundle.option.duplicate.tpl' %}
        {% endif %}
    </div>
</div>
