<div id="product-configurable" class="tab-pane">
    <div class="row">
        <div class="col-md-12 form-group">
            <div class="pull-right">
                <button data-title="{% lang noedit product_create_configurable = 'Tạo cấu hình' %}" data-url="{{ MODULE_URL }}configurable/create" data-toggle="modal" data-target="#modal-ajax" type="button" id="btn-create-configurable" class="btn btn-info">{% lang product_create_configurable = 'Tạo cấu hình' %}</button>
            </div>
        </div>
    </div>
    <div class="row" id="configurable-products">
        {% if product.configurableProducts is not empty %}
            {% set configurableAttributes = product.configurableAttributes %}
            {% set configurableProducts = product.configurableProducts %}
            {% include 'Product/Configurable/products.tpl' %}
        {% endif %}
    </div>
</div>
