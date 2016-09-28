<div id="product-option-template" class="row product-option" style="display:none;">
    <input type="hidden" name="product_option_new[]" value="" />
    <div class="col-md-12">
        <div class="box box-info">
            <div class="box-header with-border">
                <i data-widget="collapse" class="text-light-blue fa fa-chevron-circle-down"></i>
                <h3 class="box-title">{% lang product_new_option = "Tuỳ chọn mới" %}</h3>
            </div>
            <div class="box-body option-content">
                <div class="form-group col-md-4">
                    <label>{% lang product_option_title = "Tiêu đề" %}</label>
                    <input value="" name="product_option_new_title" type="text" class="form-control" />
                </div>
                <div class="form-group col-md-4">
                    <label>{% lang product_option_input_type = "Kiểu nhập liệu" %}</label>
                    <select data-group="" data-select="0" name="product_option_new_input_type" class="form-control option-input-type">
                        <option class="not-selected">--Please select--</option>
                        <option data-type="text" value="1">Text Field</option>
                        <option data-type="text" value="2">Text Area</option>
                        <option data-type="file" value="3">File</option>
                        <option data-type="select" value="4">Drop-down</option>
                        <option data-type="select" value="5">Radio button</option>
                        <option data-type="select" value="6">Checkbox</option>
                        <option data-type="select" value="7">Multiple select</option>
                        <option data-type="date-time" value="8">Date</option>
                        <option data-type="date-time" value="9">Date & Time</option>
                        <option data-type="date-time" value="10">Time</option>
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <div class="checkbox">
                        <input name="product_option_new_require" type="checkbox" class="option-require" /> {% lang product_option_require = "Bắt buộc" %}
                    </div>
                </div>
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <div>
                        <button type="button" class="remove-option btn btn-danger"><i class="fa fa-trash"></i></button>
                    </div>
                </div>
                <div class="product-option-items">
                </div>
            </div>
            <div class="box-footer">

            </div>
        </div>
    </div>
</div>
