{% for groupedProduct in groupedProducts %}
<tr>
    <td>{{ groupedProduct.getId }}</td>
    <td>Hình ảnh</td>
    <td>{{ groupedProduct.getTitle }}
        <!-- {% if not product.getId %}<input class="configurable-product-ids" type="hidden" name="configurable_product_ids[]" value="{{ groupedProduct.getId }}" />{% endif %} -->
    </td>
    <td>{{ groupedProduct.getSku }}</td>
    <td>{{ groupedProduct.getPrice }}</td>
    <td><input type="number" name="grouped-quantity" value="0" class="form-control" /></td>
    <td>
        <button title="{% lang noedit product_configurable_item_unplug = 'Gỡ sản phẩm ra khỏi cấu hình' %}" type="button" class="btn-unplug btn btn-danger"><i class="fa fa-close"></i></button>
    </td>
</tr>
{% endfor %}
