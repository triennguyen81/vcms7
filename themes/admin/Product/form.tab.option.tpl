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
        {% for option in product.getOptions %}
        <div id="product-option-saved-{{ option.getId }}" class="row product-option">
            <div class="col-md-12">
                <div class="box box-info">
                    <div class="box-header with-border">
                        <i class="draggable-handler fa fa-reorder text-muted"></i>
                        <i data-widget="collapse" class="text-light-blue fa fa-chevron-circle-down"></i>
                        <h3 class="box-title">{{ option.getTitle }}</h3>
                    </div>
                    <div class="box-body option-content">
                        <div class="form-group col-md-4">
                            <label>{% lang product_option_title = "Tiêu đề" %}</label>
                            <input data-fname="product_options_title" data-id="{{ option.getId }}" value="{{ option.getTitle }}" type="text" class="option-field-autosave form-control" />
                        </div>
                        <div class="form-group col-md-4">
                            <label>{% lang product_option_input_type = "Kiểu nhập liệu" %}</label>
                            <select data-fname="product_options_input_type" data-id="{{ option.getId }}" class="option-field-autosave form-control">
                                <option value="1"{% if option.getInputType == 1 %} selected{% endif %}>Drop-down</option>
                                <option value="2"{% if option.getInputType == 2 %} selected{% endif %}>Radio button</option>
                                <option value="3"{% if option.getInputType == 3 %} selected{% endif %}>Checkbox</option>
                                <option value="4"{% if option.getInputType == 4 %} selected{% endif %}>Multiple select</option>
                            </select>
                        </div>
                        <div class="form-group col-md-2">
                            <label>&nbsp;</label>
                            <div class="checkbox">
                                <input data-fname="product_options_required" value="1" data-id="{{ option.getId }}" {% if option.getRequired %} checked{% endif %} type="checkbox" class="option-field-autosave minimal" /> {% lang product_option_require = "Bắt buộc" %}
                            </div>
                        </div>
                        <div class="form-group col-md-2">
                            <label>&nbsp;</label>
                            <div>
                                <button data-id="{{ option.getId }}" type="button" class="remove-option btn btn-danger"><i class="fa fa-trash"></i></button>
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
                                <tr data-fname="product_option_items_order" data-id="{{ item.getId }}">
                                    <td class="dragable-handler">
                                        <i class="fa fa-reorder text-muted"></i>
                                        <input type="hidden" name="option_item_saved_{{ option.getId }}[]" value="{{ item.getProduct.getId }}" />
                                    </td>
                                    <td><input name="option-{{ option.getId }}-default-id" data-fname="product_option_options_default_id" data-id="{{ option.getId }}" {% if option.getDefaultId == item.getId %} checked{% endif %} value="{{ item.getId }}" class="option-field-autosave minimal" type="radio" /></td>
                                    <td>{{ item.getProduct.getTitle }}</td>
                                    <td>{{ item.getProduct.getSku }}</td>
                                    <td><input data-fname="product_option_items_default_quantity" data-id="{{ item.getId }}" class="option-item-autosave form-control" type="text" value="{{ item.getDefaultQuantity }}" /></td>
                                    <td><input data-fname="product_option_items_user_define" data-id="{{ item.getId }}"{% if item.getUserDefine == 1 %} checked{% endif %} class="option-item-autosave minimal" type="checkbox" /></td>
                                    <td><button data-id="{{ item.getId }}" type="button" class="btn btn-danger remove-item"><i class="fa fa-trash"></i></button></td>
                                </tr>
                                {% endfor %}
                            </tbody>
                        </table>
                    </div>
                    <div class="box-footer">
                    </div>
                </div>
            </div>
        </div>
        {% endfor %}
    </div>
    <div class="row">
        <div class="col-md-12 form-group">
            <div class="pull-right">
                <button type="button" class="add-product-option btn btn-info">{% lang product_add_option = "Thêm tuỳ chọn" %}</button>
            </div>
        </div>
    </div>
</div>
