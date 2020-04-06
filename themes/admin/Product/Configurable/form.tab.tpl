<div id="product-configurable" class="tab-pane">
    <div class="row">
        <div class="col-md-12 form-group">
            <div class="pull-right">
                <button id="btn-manual" class="btn btn-link" type="button"{{ not product.getId?' style="display: none"' }} data-toggle="modal" data-target="#modal-ajax" data-url="{{ MODULE_URL }}configuration/products&product_id={{ product.getId }}">Thêm sản phẩm đã có</button>
                <button data-title="{% lang noedit product_create_configurable = 'Tạo cấu hình' %}" data-url="{{ MODULE_URL }}configuration/create" data-toggle="modal" data-target="#modal-ajax" type="button" id="btn-create-configurable" class="btn btn-info">{% lang product_create_configurable = 'Tạo cấu hình' %}</button>
            </div>
        </div>
    </div>
    <div class="row" id="configurable-products">
    {% if product.configurableAttributes is not empty %}
        {% include 'Product/Configurable/products.saved.tpl' %}
    {% endif %}
    </div>
</div>
