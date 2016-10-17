{% if SETTING.s('product_use_option',0) %}
<style type="text/css">
.dragable-handler {
    cursor: move;
}
</style>
<div id="product_options" class="tab-pane">
    <div class="row">
        <div class="col-md-12 form-group">
            <div class="pull-right">
                <button type="button" class="add-product-option btn btn-info">{% lang product_add_option = "Thêm tuỳ chọn" %}</button>
            </div>
        </div>
    </div>
    <div class="option-draggable connected-option">
        {% include 'Product/form.tab.option.inputtype.tpl' %}
        {% include 'Product/form.tab.option.template.tpl' %}
        {% if product.getId %}
        {% include 'Product/form.tab.option.saved.tpl' %}
        {% else %}
        {% include 'Product/form.tab.option.duplicate.tpl' %}
        {% endif %}
    </div>
    <div class="row">
        <div class="col-md-12 form-group">
            <div class="pull-right">
                <button type="button" class="add-product-option btn btn-info">{% lang product_add_option = "Thêm tuỳ chọn" %}</button>
            </div>
        </div>
    </div>
</div>
{% endif %}
