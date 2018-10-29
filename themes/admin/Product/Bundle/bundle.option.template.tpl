<div id="bundle-option-template" class="row bundle-option" style="display:none;">
    <input type="hidden" name="option_new[]" value="" />
    <div class="col-md-12">
        <div class="box box-info">
            <div class="box-header with-border">
                <i data-widget="collapse" class="text-light-blue fa fa-chevron-circle-down"></i>
                <h3 class="box-title">{% lang product_new_option = 'Tuỳ chọn mới' %}</h3>
            </div>
            <div class="box-body option-content">
                <div class="form-group col-md-4">
                    <label>{% lang product_option_title = 'Tiêu đề' %}</label>
                    <input value="" name="option_new_title" type="text" class="form-control" />
                </div>
                <div class="form-group col-md-4">
                    <label>{% lang product_option_input_type = 'Kiểu nhập liệu' %}</label>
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
                <button data-url="{{ MODULE_URL }}bundle/new" data-toggle="modal" data-target="#modal-ajax" type="button" class="add-product btn btn-info">{% lang product_add_bundle_products = 'Thêm sản phẩm con vào tuỳ chọn' %}</button>
            </div>
        </div>
    </div>
</div>
