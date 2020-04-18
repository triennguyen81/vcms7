{# This template display product after submited in preview page #}
<input id="configurable-attribute-group" type="hidden" name="configuration[group]" value="{{ attributeGroup.getId }}" />
<table class="table table-hover table-striped">
    <thead>
        <tr>
            <th>Name</th>
            <th>SKU</th>
            {% for attribute in attributes %}
            <th>
                {{ attribute.getTitle }}
                <input type="hidden" name="configuration[attributes][]" class="configuration-attribute" value="{{ attribute.getId }}">
            </th>
            {% endfor %}
            <th>Price</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody id="configuration-body">
        {% for data in productData %}
        {% set productIndex = loop.index %}
        <tr>
            <td><input class="form-control" type="text" name="configuration[products][{{ loop.index }}][title]" value="{{ data['title'] }}"></td>
            <td><input class="form-control" type="text" name="configuration[products][{{ loop.index }}][sku]" value="{{ data['sku'] }}"></td>
            {% for attribute in attributes %}
            {% set attributeItem = attributeItems[data['attribute_'~attribute.getId]] %}
            <td>
                {{ attributeItem.getTitle }}
                <input type="hidden" name="configuration[products][{{ productIndex }}][attribute_{{ attribute.getId }}]" value="{{ attributeItem.getId }}" />
            </td>
            {% endfor %}
            <td><input class="form-control" type="number" name="configuration[products][{{ productIndex }}][price]" /></td>
            <td class="btn-group">
                <button type="button" class="btn-unplug btn btn-default" title="Gỡ bỏ sản phẩm ra khỏi sản phẩm cha"><i class="fa fa-unlink"></i></button>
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
