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
                            <input data-fname="product_options_title" data-id="{{ option.getId }}" value="{{ option.getTitle }}" type="text" class="product-option-field-autosave form-control" />
                        </div>
                        <div class="form-group col-md-4">
                            <label>{% lang product_option_input_type = "Kiểu nhập liệu" %}</label>
                            <select data-fname="product_options_type" data-id="{{ option.getId }}" class="product-option-field-autosave form-control">
                                {% for inputType in optionInputType.sameGroup(option.getType) %}
                                <option{{ inputType.value==option.getType?' selected':'' }} data-type="{{ inputType.group }}" value="{{ inputType.value }}">{{ inputType.name }}</option>
                                {% endfor %}
                            </select>
                        </div>
                        <div class="form-group col-md-2">
                            <label>&nbsp;</label>
                            <div class="checkbox">
                                <input data-fname="product_options_required" value="1" data-id="{{ option.getId }}" {% if option.getRequired %} checked{% endif %} type="checkbox" class="product-option-field-autosave minimal" /> {% lang product_option_require = "Bắt buộc" %}
                            </div>
                        </div>
                        <div class="form-group col-md-2">
                            <label>&nbsp;</label>
                            <div>
                                <button data-id="{{ option.getId }}" type="button" class="remove-option btn btn-danger"><i class="fa fa-trash"></i></button>
                            </div>
                        </div>
                        <table class="select-option table-dragable table table-hover table-striped">
                            <thead>
                                <tr>
                                    {% if optionInputType.getGroup(option.getType) == 'select' %}
                                    <th>{% lang product_option_item_title = "Tiêu đề" %}</th>
                                    {% endif %}
                                    <th>{% lang product_price = "Giá" %}</th>
                                    <th>{% lang product_price_type = "Loại giá" %}</th>
                                    <th>{% lang product_option_item_sku = "Mã tuỳ chọn" %}</th>
                                    {% if optionInputType.getGroup(option.getType) == 'text' %}
                                    <th>{% lang product_option_item_max_characters = "Số ký tự tối đa" %}</th>
                                    {% elseif optionInputType.getGroup(option.getType) == 'file' %}
                                    <th>{% lang product_option_item_extensions = "Đuôi file cho phép" %}</th>
                                    <th>{% lang product_option_item_max_size = "Kích thước ảnh tối đa" %}</th>
                                    <th>&nbsp;</th>
                                    {% elseif optionInputType.getGroup(option.getType) == 'select' %}
                                    <th>&nbsp;</th>
                                    {% endif %}
                                </tr>
                            </thead>
                            <tbody class="option-item-container">
                                {% for item in option.getItems %}
                                <tr>
                                    {% if optionInputType.getGroup(option.getType) == 'select' %}
                                    <td>
                                        <input data-type="select" data-id="{{ item.getId }}" data-fname="product_option_items_select_title" value="{{ item.property.title }}" name="product_option_item_title" type="text" class="product-option-item-value-autosave reset form-control" />
                                    </td>
                                    {% endif %}
                                    <td>
                                        <input data-type="numeric" data-id="{{ item.getId }}" data-fname="product_option_items_price" value="{{ item.getPrice|number_format('2','.',',') }}" type="text" class="price product-option-item-autosave vsnumber form-control" />
                                    </td>
                                    <td>
                                        <select data-id="{{ item.getId }}" data-fname="product_option_items_price_type" class="price-type product-option-item-autosave form-control">
                                            <option{{ item.getPriceType==constant('VSProductPriceType::FIXED')?' selected':'' }} value="{{ constant('VSProductPriceType::FIXED') }}">{% lang product_price_type_fixed = "Số tiền" %}</option>
                                            <option{{ item.getPriceType==constant('VSProductPriceType::PERCENT')?' selected':'' }} value="{{ constant('VSProductPriceType::PERCENT') }}">{% lang product_price_type_percent = "Phần trăm" %}</option>
                                        </select>
                                    </td>
                                    <td><input data-id="{{ item.getId }}" data-fname="product_option_items_sku" value="{{ item.getSku }}" type="text" class="sku product-option-item-autosave form-control" /></td>
                                    {% if optionInputType.getGroup(option.getType) == 'text' %}
                                    <td><input data-type="text" data-id="{{ item.getId }}" data-fname="product_option_items_text_max_characters" value="{{ item.property.maxCharacters }}" type="text" class="product-option-item-value-autosave form-control" /></td>
                                    {% elseif optionInputType.getGroup(option.getType) == 'file' %}
                                    <td><input data-type="file" data-id="{{ item.getId }}" data-fname="product_option_items_file_allowed_extensions" value="{{ item.property.allowedExtensions }}" type="text" class="product-option-item-value-autosave form-control" /></td>
                                    <td><input data-type="file" data-id="{{ item.getId }}" data-fname="product_option_items_file_max_width" value="{{ item.property.maxWidth }}" type="text" class="product-option-item-value-autosave form-control" /></td>
                                    <td><input data-type="file" data-id="{{ item.getId }}" data-fname="product_option_items_file_max_height" value="{{ item.property.maxHeight }}" type="text" class="product-option-item-value-autosave form-control" /></td>
                                    {% elseif optionInputType.getGroup(option.getType) == 'select' %}
                                    <td><button data-id="{{ item.getId }}" type="button" class="remove-item btn btn-danger"><i class="fa fa-trash"></i></button></td>
                                    {% endif %}
                                </tr>
                                {% endfor %}
                            </tbody>
                            {% if optionInputType.getGroup(option.getType) == 'select' %}
                            <tfoot>
                                <tr><td colspan=5><button data-id="{{ option.getId }}" type="button" class="add-value btn btn-default">{% lang product_option_addvalue = "Thêm giá trị" %}</button></td></tr>
                            </tfoot>
                            {% endif %}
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
