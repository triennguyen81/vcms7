{% for product in products %}
{% set productIndex = loop.index %}
<tr>
    <td>
        {{ product.getTitle }}
        <input class="form-control" type="hidden" name="configuration[products][{{ loop.index }}][id]" value="{{ product.getId }}">
    </td>
    <td>{{ product.getSku }}</td>
    {% for attribute in attributes %}
    <td>
        {{ product.attribute(attribute.getKey) }}
    </td>
    {% endfor %}
    <td><input class="form-control" type="number" name="configuration[products][{{ productIndex }}][price]" value="{{ product.getPrice }}" /></td>
    <td class="btn-group">
        <button type="button" class="btn-unplug btn btn-default" title="Gỡ bỏ sản phẩm ra khỏi sản phẩm cha"><i class="fa fa-unlink"></i></button>
    </td>
</tr>
{% endfor %}