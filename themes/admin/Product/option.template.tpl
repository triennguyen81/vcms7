<div id="product-option-template" class="row product-option" style="display:none;">
    <input type="hidden" name="product_option_new[]" value="" />
    <div class="col-md-12">
        <div class="box box-info">
            <div class="box-header with-border">
                <i data-widget="collapse" class="text-light-blue fa fa-chevron-circle-down"></i>
                <h3 class="box-title">{% lang product_new_option = 'Tuỳ chọn mới' %}</h3>
            </div>
            <div class="box-body option-content">
                <div class="form-group col-md-4">
                    <label>{% lang product_option_title = 'Tiêu đề' %}</label>
                    <input value="" name="product_option_new_title" type="text" class="form-control" />
                </div>
                <div class="form-group col-md-4">
                    <label>{% lang product_option_input_type = 'Kiểu nhập liệu' %}</label>
                    <select data-group="" data-select="0" name="product_option_new_input_type" class="form-control option-input-type">
                        <option class="not-selected">--{% lang noedit product_option_select_input_type = 'Vui lòng chọn' %}--</option>
                        {% for inputType in optionInputType.all %}
                        <option data-type="{{ inputType.group }}" value="{{ inputType.value }}">{{ inputType.name }}</option>
                        {% endfor %}
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <label>&nbsp;</label>
                    <div class="checkbox">
                        <input name="product_option_new_require" type="checkbox" class="option-require" /> {% lang product_option_require = 'Bắt buộc' %}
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
