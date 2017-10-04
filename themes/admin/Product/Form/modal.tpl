<form id="frm-product" name="frm" role="form" action="{{ BASE_URL }}product/quicksave" method="post">
<div id="modal-product" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">
                <i class="fa fa-plus-circle text-light-blue"></i>
                {{ LANG.t(REQUEST.vs(0)~'_modal_create_title','Tạo nhanh sản phẩm mới') }}
                </h4>
            </div>
            <div class="modal-body">
                <div id="product-modal-error" class="alert alert-danger alert-dismissible" style="display: none;">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <h4><i class="icon fa fa-ban"></i> {% lang global_error_header = 'Có lỗi xảy ra!' %}</h4>
                    <div id="product-modal-error-message"></div>
                </div>
                <div class="box">
                    <div class="box-body">
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="product-title">{{ LANG.t(REQUEST.vs(0)~'_product_title', 'Tên sản phẩm') }} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                                <input type="text" class="form-control inputSlug" id="product-title" name="title" placeholder="">
                                <p class="help-block">{{ LANG.t(REQUEST.vs(0)~'_title_help', 'Ví dụ: Macbook Pro Retina - Mid 2016') }}.</p>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="product-sku">{{ LANG.t(REQUEST.vs(0)~'_product_code', 'Mã sản phẩm') }} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                                <input type="text" class="form-control" id="product-sku" name="sku" placeholder="">
                                <p class="help-block">{{ LANG.t(REQUEST.vs(0)~'_product_code_help', 'Dùng cho việc tra cứu mã sản phẩm nhanh trong kho. Ví dụ: MPR2016') }}.</p>
                            </div>
                        </div>
                        <div class="row">
                            {% if SETTING.s(REQUEST.vs(0) ~ '_product_price', 0) %}
                            <div class="form-group col-md-6">
                                <label for="product-price">{{ LANG.t(REQUEST.vs(0)~'_product_price', 'Giá bán') }}</label>
                                <div class="input-group">
                                    <input type="text" class="form-control vsnumber" id="product-price" name="price" placeholder="" style="text-align: right;" />
                                    <span class="input-group-addon">{% lang global_currency_default = 'đ' %}</span>
                                </div>
                            </div>
                            {% endif %}
                            <div class="form-group col-md-6">
                                <label for="product-unit">{% lang product_unit = 'Đơn vị tính' %}</label>
                                <select data-placeholder="{% lang product_input_unit = 'Nhập đơn vị' %}" name="unit" id="product-unit" style="width: 100%" class="product-unit">
                                    <option></option>
                                    {% for unit in productUnits %}
                                    <option value="{{ unit.getId }}">{{ unit.getTitle }}</option>
                                    {% endfor %}
                                </select>
                                <p class="help-block">{% lang product_unit_help = 'Nhập tên đơn vị và chọn từ danh sách hoặc tạo đơn vị mới bằng phím ENTER với tên đơn vị đã nhập.' %}</p>
                            </div>
                        </div><!-- .row -->
                        <input class="returnSlug inputSlug" type="hidden" name="slug" />
                        <input type="hidden" name="visibility" value="{{ constant('VSProductVisibility::CATALOG_SEARCH') }}" />
                        <input type="hidden" name="status" value="1" />
                    </div>
                    <!-- /.box-body -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="pull-left btn btn-default" data-dismiss="modal"><i class="fa fa-close"></i> {% lang global_btn_cancel = "Bỏ qua" %}</button>
                <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> {% lang global_btn_add = "Thêm" %}</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
</form>
