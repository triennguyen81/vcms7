{% for option in product.getOptions %}
<div id="product-option-{{ option.getId }}" class="row product-option">
    <input type="hidden" name="product_option_new[]" value="{{ option.getId }}" />
    <div class="col-md-12">
        <div class="box box-info">
            <div class="box-header with-border">
                <i class="draggable-handler fa fa-reorder text-muted"></i>
                <i data-widget="collapse" class="text-light-blue fa fa-chevron-circle-down"></i>
                <h3 class="box-title">{{ option.getTitle }}</h3>
            </div>
            <div class="box-body option-content">
                <div class="form-group col-md-4">
                    <label>{% lang product_option_title = 'Tiêu đề' %}</label>
                    <input value="{{ option.getTitle }}" name="product_option_new_title_{{ option.getId }}" type="text" class="form-control" />
                </div>
                <div class="form-group col-md-4">
                    <label>{% lang product_option_input_type = 'Kiểu nhập liệu' %}</label>
                    <select data-group="{{ optionInputType.getGroup(option.getType) }}" data-select="1" name="product_option_new_input_type_{{ option.getId }}" class="form-control option-input-type">
                        {% for inputType in optionInputType.all %}
                        <option{{ inputType.value==option.getType?' selected':''}} data-type="{{ inputType.group }}" value="{{ inputType.value }}">{{ inputType.name }}</option>
                        {% endfor %}
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <div class="checkbox">
                        <input{{ option.getRequired?' checked':''}} name="product_option_new_require_{{ option.getId }}" type="checkbox" class="minimal option-require" /> {% lang product_option_require = 'Bắt buộc' %}
                    </div>
                </div>
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <div>
                        <button type="button" class="remove-option btn btn-danger"><i class="fa fa-trash"></i></button>
                    </div>
                </div>
                <table class="select-option table-dragable table table-hover table-striped">
                    <thead>
                        <tr>
                            {% if optionInputType.getGroup(option.getType) == 'select' %}
                            <th>{% lang product_option_item_title = 'Tiêu đề' %}</th>
                            {% endif %}
                            <th>{% lang product_price = 'Giá' %}</th>
                            <th>{% lang product_price_type = 'Loại giá' %}</th>
                            <th>{% lang product_option_item_sku = 'Mã tuỳ chọn' %}</th>
                            {% if optionInputType.getGroup(option.getType) == 'text' %}
                            <th>{% lang product_option_item_max_characters = 'Số ký tự tối đa' %}</th>
                            {% elseif optionInputType.getGroup(option.getType) == 'file' %}
                            <th>{% lang product_option_item_extensions = 'Đuôi file cho phép' %}</th>
                            <th>{% lang product_option_item_max_size = 'Kích thước ảnh tối đa' %}</th>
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
                                <input name="product_option_new_item_{{ option.getId }}[]" value="{{ loop.index }}" type="hidden" />
                                <input value="{{ item.property.title }}" name="product_option_new_item_title_{{ option.getId }}_{{ loop.index }}" type="text" class="reset form-control" />
                            </td>
                            {% endif %}
                            <td>
                                <input value="{{ item.getPrice|number_format(2,'.',',') }}" name="product_option_new_item_price_{{ option.getId }}_{{ loop.index }}" type="text" class="vsnumber form-control" />
                            </td>
                            <td>
                                <select name="product_option_new_item_price_type_{{ option.getId }}_{{ loop.index }}" class="form-control">
                                    <option{{ item.getPriceType==constant('VSProductPriceType::FIXED')?' selected':'' }} value="{{ constant('VSProductPriceType::FIXED') }}">{% lang product_price_type_fixed = 'Số tiền' %}</option>
                                    <option{{ item.getPriceType==constant('VSProductPriceType::PERCENT')?' selected':'' }} value="{{ constant('VSProductPriceType::PERCENT') }}">{% lang product_price_type_percent = 'Phần trăm' %}</option>
                                </select>
                            </td>
                            <td><input name="product_option_new_item_sku_{{ option.getId }}_{{ loop.index }}" type="text" class="reset form-control" /></td>
                            {% if optionInputType.getGroup(option.getType) == 'text' %}
                            <td><input value="{{ item.property.maxCharacters }}" name="product_option_new_item_max_characters_{{ option.getId }}_{{ loop.index }}" type="text" class="form-control" /></td>
                            {% elseif optionInputType.getGroup(option.getType) == 'file' %}
                            <td><input value="{{ item.property.allowedExtensions }}" name="product_option_new_item_extensions_{{ option.getId }}_{{ loop.index }}" type="text" class="form-control" /></td>
                            <td><input name="product_option_new_item_width_{{ option.getId }}_{{ loop.index }}" value="{{ item.property.maxWidth }}" type="text" class="form-control" /></td>
                            <td><input name="product_option_new_item_height_{{ option.getId }}_{{ loop.index }}" value="{{ item.property.maxHeight }}" type="text" class="form-control" /></td>
                            {% elseif optionInputType.getGroup(option.getType) == 'select' %}
                            <td><button data-id="{{ item.getId }}" type="button" class="remove-item btn btn-danger"><i class="fa fa-trash"></i></button></td>
                            {% endif %}
                        </tr>
                        {% endfor %}
                    </tbody>
                    {% if optionInputType.getGroup(option.getType) == 'select' %}
                    <tfoot>
                        <tr><td colspan=5><button type="button" class="add-value btn btn-default">{% lang product_option_addvalue = 'Thêm giá trị' %}</button></td></tr>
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
