{% for option in product.getBundleOptions %}
<div id="bundle-option-{{ option.getId }}" class="row bundle-option">
    <input type="hidden" name="option_new[]" value="{{ option.getId }}" />
    <div class="col-md-12">
        <div class="box box-info">
            <div class="box-header with-border">
                <i data-widget="collapse" class="text-light-blue fa fa-chevron-circle-down"></i>
                <h3 class="box-title">{% lang product_new_option = 'Tuỳ chọn mới' %}</h3>
            </div>
            <div class="box-body option-content">
                <div class="form-group col-md-4">
                    <label>{% lang product_option_title = 'Tiêu đề' %}</label>
                    <input value="{{ option.getTitle }}" name="option_new_title_{{ option.getId }}" type="text" class="form-control" />
                </div>
                <div class="form-group col-md-4">
                    <label>{% lang product_option_input_type = 'Kiểu nhập liệu' %}</label>
                    <select name="option_new_input_type_{{ option.getId }}" class="form-control">
                        <option value="1"{% if option.getInputType == 1 %} selected{% endif %}>Drop-down</option>
                        <option value="2"{% if option.getInputType == 2 %} selected{% endif %}>Radio button</option>
                        <option value="3"{% if option.getInputType == 3 %} selected{% endif %}>Checkbox</option>
                        <option value="4"{% if option.getInputType == 4 %} selected{% endif %}>Multiple select</option>
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <div class="checkbox">
                        <input{% if option.getRequired %} checked{% endif %} name="option_new_require_{{ option.getId }}" type="checkbox" class="minimal option-require" /> Required
                    </div>
                </div>
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <div>
                        <button type="button" class="remove-option btn btn-danger"><i class="fa fa-trash"></i></button>
                    </div>
                </div>
                <table style="position:relative;" class="table-dragable table table-hover table-striped">
                    <thead>
                        <tr>
                            <th>&nbsp;</th>
                            <th>Is default</th>
                            <th>Name</th>
                            <th>SKU</th>
                            <th>Default quantity</th>
                            <th>User defined</th>
                            <th>&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody class="connected-sortable">
                        {% for key,item in option.getItems %}
                        <tr>
                            <td class="dragable-handler">
                                <i class="fa fa-reorder text-muted"></i>
                                <input type="hidden" name="option_item_{{ option.getId }}[]" value="{{ item.getProduct.getId }}" />
                            </td>
                            <td>
                                <input{% if option.getDefaultId == key %} checked{% endif %} name="option_new_{{ option.getId }}_default_item_id" value="{{ key }}" class="minimal" type="radio" />
                            </td>
                            <td>{{ item.product.getTitle }}</td>
                            <td>{{ item.product.getSku }}</td>
                            <td>
                                <input name="option_item_{{ option.getId }}_{{ key }}_default_quantity" class="form-control" type="text" value="{{ item.getDefaultQuantity }}" />
                            </td>
                            <td>
                                <input{% if item.getUserDefine == 1 %} checked{% endif %} name="option_item_{{ option.getId }}_{{ key }}_user_define" class="minimal" type="checkbox" />
                            </td>
                            <td><button type="button" class="btn btn-danger remove-item"><i class="fa fa-trash"></i></button></td>
                        </tr>
                        {% endfor %}
                    </tbody>
                </table>
            </div>
            <div class="box-footer">
                <button data-newid="{{ option.getId }}" data-url="{{ MODULE_URL }}bundle/new/{{ option.getId }}" data-toggle="modal" data-target="#modal-ajax" type="button" class="add-product btn btn-info">{% lang product_add_bundle_products = 'Thêm sản phẩm con vào tuỳ chọn' %}</button>
            </div>
        </div>
    </div>
</div>
{% endfor %}
