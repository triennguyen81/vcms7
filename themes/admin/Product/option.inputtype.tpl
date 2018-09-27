<div id="product-option-input-type-template" style="display: none;">
    <table class="text-option table-dragable table table-hover table-striped">
        <thead>
            <tr>
                <th>{% lang product_price = 'Giá' %}</th>
                <th>{% lang product_price_type = 'Loại giá' %}</th>
                <th>{% lang product_option_item_sku = 'Mã tuỳ chọn' %}</th>
                <th>{% lang product_option_item_max_characters = 'Số ký tự tối đa' %}</th>
            </tr>
        </thead>
        <tbody class="option-item-container">
            <tr>
                <td>
                    <input name="product_option_new_item" type="hidden" />
                    <input name="product_option_new_item_price" type="text" class="vsnumber form-control" />
                </td>
                <td>
                    <select name="product_option_new_item_price_type" class="form-control">
                        <option value="{{ constant('VSProductPriceType::FIXED') }}">{% lang product_price_type_fixed = 'Số tiền' %}</option>
                        <option value="{{ constant('VSProductPriceType::PERCENT') }}">{% lang product_price_type_percent = 'Phần trăm' %}</option>
                    </select>
                </td>
                <td><input name="product_option_new_item_sku" type="text" class="form-control" /></td>
                <td><input name="product_option_new_item_max_characters" type="text" class="form-control" /></td>
            </tr>
        </tbody>
    </table>
    <table class="file-option table-dragable table table-hover table-striped">
        <thead>
            <tr>
                <th>{% lang product_price = 'Giá' %}</th>
                <th>{% lang product_price_type = 'Loại giá' %}</th>
                <th>{% lang product_option_item_sku = 'Mã tuỳ chọn' %}</th>
                <th>{% lang product_option_item_extensions = 'Đuôi file cho phép' %}</th>
                <th>{% lang product_option_item_max_size = 'Kích thước ảnh tối đa' %}</th>
                <th>&nbsp;</th>
            </tr>
        </thead>
        <tbody class="option-item-container">
            <tr>
                <td>
                    <input name="product_option_new_item" type="hidden" />
                    <input name="product_option_new_item_price" type="text" class="vsnumber form-control" />
                </td>
                <td>
                    <select name="product_option_new_item_price_type" class="form-control">
                        <option value="{{ constant('VSProductPriceType::FIXED') }}">{% lang product_price_type_fixed = 'Số tiền' %}</option>
                        <option value="{{ constant('VSProductPriceType::PERCENT') }}">{% lang product_price_type_percent = 'Phần trăm' %}</option>
                    </select>
                </td>
                <td><input name="product_option_new_item_sku" type="text" class="form-control" /></td>
                <td><input name="product_option_new_item_extensions" type="text" class="form-control" /></td>
                <td><input name="product_option_new_item_width" type="text" class="form-control" /></td>
                <td><input name="product_option_new_item_height" type="text" class="form-control" /></td>
            </tr>
        </tbody>
    </table>
    <table class="select-option table-dragable table table-hover table-striped">
        <thead>
            <tr>
                <th>{% lang product_option_item_title = 'Tiêu đề' %}</th>
                <th>{% lang product_price = 'Giá' %}</th>
                <th>{% lang product_price_type = 'Loại giá' %}</th>
                <th>{% lang product_option_item_sku = 'Mã tuỳ chọn' %}</th>
                <th>&nbsp;</th>
            </tr>
        </thead>
        <tbody class="option-item-container">
            <tr>
                <td>
                    <input class="item-id" name="product_option_new_item" type="hidden" />
                    <input name="product_option_new_item_title" type="text" class="reset form-control" />
                </td>
                <td><input name="product_option_new_item_price" type="text" class="vsnumber form-control" /></td>
                <td>
                    <select name="product_option_new_item_price_type" class="form-control">
                        <option value="{{ constant('VSProductPriceType::FIXED') }}">{% lang product_price_type_fixed = 'Số tiền' %}</option>
                        <option value="{{ constant('VSProductPriceType::PERCENT') }}">{% lang product_price_type_percent = 'Phần trăm' %}</option>
                    </select>
                </td>
                <td><input name="product_option_new_item_sku" type="text" class="reset form-control" /></td>
                <td><button type="button" class="remove-item btn btn-danger"><i class="fa fa-trash"></i></button></td>
            </tr>
        </tbody>
        <tfoot>
            <tr><td colspan=5><button type="button" class="add-value btn btn-default">{% lang product_option_addvalue = 'Thêm giá trị' %}</button></td></tr>
        </tfoot>
    </table>
    <table class="date-time-option table-dragable table table-hover table-striped">
        <thead>
            <tr>
                <th>{% lang product_price = 'Giá' %}</th>
                <th>{% lang product_price_type = 'Loại giá' %}</th>
                <th>{% lang product_option_item_sku = 'Mã tuỳ chọn' %}</th>
            </tr>
        </thead>
        <tbody class="connected-sortable">
            <tr>
                <td>
                    <input name="product_option_new_item" type="hidden" />
                    <input name="product_option_new_item_price" type="text" class="vsnumber form-control" />
                </td>
                <td>
                    <select name="product_option_new_item_price_type" class="form-control">
                        <option value="{{ constant('VSProductPriceType::FIXED') }}">{% lang product_price_type_fixed = 'Số tiền' %}</option>
                        <option value="{{ constant('VSProductPriceType::PERCENT') }}">{% lang product_price_type_percent = 'Phần trăm' %}</option>
                    </select>
                </td>
                <td><input name="product_option_new_item_sku" type="text" class="form-control" /></td>
            </tr>
        </tbody>
    </table>
</div>
