<input id="configurable-attribute-group" type="hidden" name="configuration[group]" value="{{ product.configurableAttributeGroup.getId }}" />
<table class="table table-hover table-striped">
    <thead>
        <tr>
            <th>Name</th>
            <th>SKU</th>
            {% for attribute in product.configurableAttributes %}
            <th>
                {{ attribute.getTitle }}
                <input type="hidden" name="configuration[attributes][]" class="configuration-attribute" value="{{ attribute.getId }}">
            </th>
            {% endfor %}
            <th>Price</th>
            <th>Status</th>
            <th>Tác vụ</th>
        </tr>
    </thead>
    <tbody id="configuration-body">
        {% for configurableProduct in product.configurableProducts %}
        {% set productIndex = loop.index %}
        <tr data-id="{{ configurableProduct.getId }}">
            <td>
                {{ configurableProduct.getTitle }}
                
            </td>
            <td>{{ configurableProduct.getSku }}</td>
            {% for configurableAttribute in product.configurableAttributes %}
            <td>
                {% include 'Product/Configurable/attribute.display.tpl' %}
            </td>
            {% endfor %}
            <td>${{ configurableProduct.getPrice|number_format(2,'.','') }}</td>
            <td>
                <a class="vs-status" data-id="{{ configurableProduct.getId }}" data-status={{ configurableProduct.getStatus?'true':'false' }} href="#" title="{% if configurableProduct.getStatus %}{% lang global_btn_status_enable = 'Trạng thái đang được bật, bấm vào đây để TẮT' %}{% else %}{% lang global_btn_status_disable = 'Trạng thái đang được tắt, bấm vào đây để BẬT' %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ configurableProduct.getStatus?'on':'off' }}"></i></a>
            </td>
            <td class="btn-group">
                <button data-id="{{ configurableProduct.getId }}" type="button" class="btn-unplug btn btn-default" title="Gỡ bỏ sản phẩm ra khỏi sản phẩm cha"><i class="fa fa-unlink"></i></button>
                <button data-id="{{ configurableProduct.getId }}" type="button" class="btn-remove btn btn-danger" title="Xóa sản phẩm khỏi hệ thống"><i class="fa fa-close"></i></button>
            </td>
        </tr>
        {% endfor %}
    </tbody>
    <tfoot>
        <tr>
            <td colspan="{{ (attributes|length) + 3 }}">
                <small class="text-muted">Right click on each row to open context menu for more actions.</small>
            </td>
        </tr>
    </tfoot>
</table>
<style type="text/css">
.modal-dialog {
    width: 80% !important;
}
</style>
