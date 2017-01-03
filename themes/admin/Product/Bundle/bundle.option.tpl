{% if addType == 'new' %}
{% for key,item in items %}
<tr>
    <td class="dragable-handler">
        <i class="fa fa-reorder text-muted"></i>
        <input type="hidden" name="option_item_{{ optionId }}[]" value="{{ key }}" />
    </td>
    <td>
        <input name="option_new_{{ optionId }}_default_item_id" value="{{ key }}" class="minimal" type="radio" />
    </td>
    <td>{{ item.getTitle }}</td>
    <td>{{ item.getSku }}</td>
    <td>
        <input name="option_item_{{ optionId }}_{{ key }}_default_quantity" class="form-control" type="text" value="1" />
    </td>
    <td>
        <input name="option_item_{{ optionId }}_{{ key }}_user_define" class="minimal" type="checkbox" />
    </td>
    <td><button type="button" class="btn btn-danger remove-item"><i class="fa fa-trash"></i></button></td>
</tr>
{% endfor %}
{% else %}
{% for key,item in items %}
<tr data-fname="product_bundle_items_order" data-id="{{ key }}">
    <td class="dragable-handler">
        <i class="fa fa-reorder text-muted"></i>
        <input type="hidden" name="option_item_saved_{{ optionId }}[]" value="{{ key }}" />
    </td>
    <td>
        <input name="option-{{ optionId }}-default-id" data-fname="product_bundle_options_default_id" data-id="{{ optionId }}" value="{{ key }}" class="option-field-autosave minimal" type="radio" />
    </td>
    <td>{{ item.getProduct.getTitle }}</td>
    <td>{{ item.getProduct.getSku }}</td>
    <td>
        <input data-fname="product_bundle_items_default_quantity" data-id="{{ key }}" class="option-item-autosave form-control" type="text" value="{{ item.getDefaultQuantity }}" />
    </td>
    <td>
        <input data-fname="product_bundle_items_user_define" data-id="{{ item.getId }}" class="option-item-autosave minimal" type="checkbox" />
    </td>
    <td><button data-id="{{ item.getId }}" type="button" class="btn btn-danger remove-item"><i class="fa fa-trash"></i></button></td>
</tr>
{% endfor %}
{% endif %}
{# just render these with ajax only #}
{% if ajax %}
<script type="text/javascript">
$('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
    checkboxClass: 'icheckbox_minimal-blue',
    radioClass: 'iradio_minimal-blue'
});
</script>
{% include 'Product/Bundle/bundle.option.item.sort.js.tpl' %}
{% endif %}
