{% for attribute in configurableAttributes %}
<input class="configurable-attribute" type="hidden" name="configurable_attributes[]" value="{{ attribute.getId }}" />
{% endfor %}
<table class="table table-hover table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>{% lang product_name = "Tên sản phẩm" %}</th>
            <th>{% lang product_sku = "Mã sản phẩm" %}</th>
            {% for attribute in configurableAttributes %}
            <th>{{ attribute.getTitle }}</th>
            {% endfor %}
            {% if SETTING.s(REQUEST.vs(0)~'_configuration_price', 0)==1 %}<th>Price</th>{% endif %}
            <th>{% lang product_action = "Tác vụ" %}</th>
        </tr>
    </thead>
    <tbody id="table-configurable-product-body">
        {% for configurableProduct in configurableProducts %}
        <tr>
            <td>{{ configurableProduct.getId }}</td>
            <td>{{ configurableProduct.getTitle }}
                <input class="configurable-product-ids" type="hidden" name="configurable_product_ids[]" value="{{ configurableProduct.getId }}" />
            </td>
            <td>{{ configurableProduct.getSku }}</td>
            {% for attribute in configurableAttributes %}
            <td>{{ configurableProduct.attribute(attribute.getKey).name }}</td>
            {% endfor %}
            {% if SETTING.s(REQUEST.vs(0)~'_configuration_price', 0)==1 %}<td><input type="text" value="{{ configurableProduct.getPrice }}" /></td>{% endif %}
            <td>
                <button title="{% lang noedit product_configurable_item_unplug = "Gỡ sản phẩm ra khỏi cấu hình" %}" type="button" class="btn-unplug btn btn-danger"><i class="fa fa-close"></i></button>
                <button data-id="{{ configurableProduct.getId }}" title="{% lang noedit product_configurable_item_remove = "Xoá sản phẩm khỏi hệ thống" %}" type="button" class="btn-remove btn btn-danger"><i class="fa fa-trash"></i></button>
            </td>
        </tr>
        {% endfor %}
    </tbody>
</table>
<style type="text/css">
.modal-dialog {
    width: 80% !important;
}
</style>
