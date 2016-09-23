<style type="text/css">
.dragable-handler {
    cursor: move;
}
</style>
<div id="product_bundle" class="tab-pane">
    <div class="row">
        <div class="col-md-12 form-group">
            <div class="pull-right">
                <button type="button" id="bundle-add-option" class="btn btn-info">Thêm tuỳ chọn</button>
            </div>
        </div>
    </div>
    <div class="option-draggable connected-option">
        <div id="bundle-option-template" class="row bundle-option" style="display:none;">
            <input type="hidden" name="option_new[]" value="" />
            <div class="col-md-12">
                <div class="box box-info">
                    <div class="box-header with-border">
                        <i data-widget="collapse" class="text-light-blue fa fa-chevron-circle-down"></i>
                        <h3 class="box-title">Tuỳ chọn mới</h3>
                    </div>
                    <div class="box-body option-content">
                        <div class="form-group col-md-4">
                            <label>Option title</label>
                            <input value="" name="option_new_title" type="text" class="form-control" />
                        </div>
                        <div class="form-group col-md-4">
                            <label>Input type</label>
                            <select name="option_new_input_type" class="form-control">
                                <option value="1">Drop-down</option>
                                <option value="2">Radio button</option>
                                <option value="3">Checkbox</option>
                                <option value="4">Multiple select</option>
                            </select>
                        </div>
                        <div class="form-group col-md-2">
                            <label>&nbsp;</label>
                            <div class="checkbox">
                                <input name="option_new_require" type="checkbox" class="option-require" /> Required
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
                            </tbody>
                        </table>
                    </div>
                    <div class="box-footer">
                        <button data-url="{{ MODULE_URL }}bundle/new" data-toggle="modal" data-target="#modal-ajax" type="button" class="add-product btn btn-info">Add products to option</button>
                    </div>
                </div>
            </div>
        </div>
        {% for option in product.getBundleOptions %}
        <div id="bundle-option-saved-{{ option.getId }}" class="row bundle-option">
            <div class="col-md-12">
                <div class="box box-info">
                    <div class="box-header with-border">
                        <i class="draggable-handler fa fa-reorder text-muted"></i>
                        <i data-widget="collapse" class="text-light-blue fa fa-chevron-circle-down"></i>
                        <h3 class="box-title">{{ option.getTitle }}</h3>
                    </div>
                    <div class="box-body option-content">
                        <div class="form-group col-md-4">
                            <label>Option title</label>
                            <input data-fname="product_bundle_options_title" data-id="{{ option.getId }}" value="{{ option.getTitle }}" type="text" class="option-field-autosave form-control" />
                        </div>
                        <div class="form-group col-md-4">
                            <label>Input type</label>
                            <select data-fname="product_bundle_options_input_type" data-id="{{ option.getId }}" class="option-field-autosave form-control">
                                <option value="1"{% if option.getInputType == 1 %} selected{% endif %}>Drop-down</option>
                                <option value="2"{% if option.getInputType == 2 %} selected{% endif %}>Radio button</option>
                                <option value="3"{% if option.getInputType == 3 %} selected{% endif %}>Checkbox</option>
                                <option value="4"{% if option.getInputType == 4 %} selected{% endif %}>Multiple select</option>
                            </select>
                        </div>
                        <div class="form-group col-md-2">
                            <label>&nbsp;</label>
                            <div class="checkbox">
                                <input data-fname="product_bundle_options_required" value="1" data-id="{{ option.getId }}" {% if option.getRequired %} checked{% endif %} type="checkbox" class="option-field-autosave minimal" /> Required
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
                                <tr data-fname="product_bundle_items_order" data-id="{{ item.getId }}">
                                    <td class="dragable-handler">
                                        <i class="fa fa-reorder text-muted"></i>
                                        <input type="hidden" name="option_item_saved_{{ option.getId }}[]" value="{{ item.getProduct.getId }}" />
                                    </td>
                                    <td><input name="option-{{ option.getId }}-default-id" data-fname="product_bundle_options_default_id" data-id="{{ option.getId }}" {% if option.getDefaultId == item.getProduct.getId %} checked{% endif %} value="{{ item.getProduct.getId }}" class="option-field-autosave minimal" type="radio" /></td>
                                    <td>{{ item.getProduct.getTitle }}</td>
                                    <td>{{ item.getProduct.getSku }}</td>
                                    <td><input data-fname="product_bundle_items_default_quantity" data-id="{{ item.getId }}" class="option-item-autosave form-control" type="text" value="{{ item.getDefaultQuantity }}" /></td>
                                    <td><input data-fname="product_bundle_items_user_define" data-id="{{ item.getId }}"{% if item.getUserDefine == 1 %} checked{% endif %} class="option-item-autosave minimal" type="checkbox" /></td>
                                    <td><button data-id="{{ item.getId }}" type="button" class="btn btn-danger remove-item"><i class="fa fa-trash"></i></button></td>
                                </tr>
                                {% endfor %}
                            </tbody>
                        </table>
                    </div>
                    <div class="box-footer">
                        <button data-id="{{ option.getId }}" data-url="{{ MODULE_URL }}bundle/edit/{{ option.getId }}" data-toggle="modal" data-target="#modal-ajax" type="button" class="add-product btn btn-info">Add products to option</button>
                    </div>
                </div>
            </div>
        </div>
        {% endfor %}
    </div>
</div>
