{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}assets/css/erp.css">
{% endblock %}
{% block header %}{% lang warehouse_deposit_header = 'Nhập hàng vào kho' %}{% endblock %}
{% block body %}
<form id="frm-warehouse-deposit" action="{{ MODULE_URL }}deposit" method="post">
<input type="hidden" name="warehouse_id" value="{{ warehouse.getId }}" />
<div class="col-lg-12" style="max-width: 1240px">
    <div class="box box-info">
        <div class="box-header">
            <div class="pull-right btn-group">
                <a href="{{ MODULE_URL }}" class="btn btn-default"><i class="fa fa-reply"></i> {% lang global_back = "Quay lại" %}</a>
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
            </div>
            <i class="fa fa-sign-in text-light-blue"></i>
            <h3 class="box-title">{% lang warehouse_name = 'Kho hàng' %}: <b>{{ warehouse.getTitle }}</b></h3>
            <p class="help-block">
                <u>{% lang warehouse_phone = 'Điện thoại' %}</u>: {{ warehouse.getPhone }}
                - <u>{% lang warehouse_address = 'Địa chỉ' %}</u>: {{ warehouse.getAddress }}
                - <u>{% lang warehouse_email = 'Email' %}</u>: {{ warehouse.getEmail }}
            </p>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <div class="col-lg-12">
                <div class="row form-group">
                    <div class="col-md-3 col-sm-5 col-xs-6" style="max-width: 220px;">
                        <label>{% lang warehouse_deposit_date = 'Ngày nhập hàng' %}</label>
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-calendar"></i>
                            </div>
                           <input type="text" placeholder="{% lang noedit warehouse_date_today = "Hôm nay" %}" class="datepicker form-control" name="date" />
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-7 col-sm-8 col-xs-6" style="min-width: 400px">
                        <label>{% lang warehouse_deposit_deliver = 'Người giao hàng' %}</label>
                        <div class="input-group">
                            <select data-closing-callback="initProfileName" name="deliver_id" style="width: 200px;" class="warehouse-deliver">
                            </select>
                            <span class="input-group-btn inline">
                                <button data-toggle="modal" data-target="#modal-profile" data-callback="warehouseCreateProfile"  type="button" class="btn-add-profile btn btn-info">{% lang profile_btn_quick_create = 'Thêm người giao hàng' %}</button>
                            </span>
                        </div>
                        <p class="help-block">{% lang profile_btn_quick_create_help = 'Bấm thêm người giao hàng nếu không tìm thấy trong danh sách.' %}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <table class="vs-table vs-table-bordered table table-responsive table-hover table-striped" style="max-width: 1000px;">
                            <thead>
                                <tr>
                                    <th style="width: 30px;" rowspan=2>{% lang warehouse_no = "STT" %}
                                    <th rowspan=2>{% lang warehouse_product = 'Sản phẩm' %}</th>
                                    <th style="width: 120px;" rowspan=2>{% lang warehouse_title_quantity = 'Số lượng' %}</th>
                                    <th style="width: 180px;" rowspan=2>{% lang warehouse_unit = 'Đơn vị tính' %}</th>
                                    <th style="width: 50px;" rowspan=2>&nbsp;</th>
                                    <th class="hidden-xs" colspan=2>{% lang warehouse_latest_input_quantity = 'Ghi nhận tồn gần nhất' %}</th>
                                    <th class="hidden-xs"colspan=2>{% lang warehouse_latest_input_deposit = 'Lần nhập hàng gần nhất' %}</th>
                                </tr>
                                <tr>
                                    <th class="hidden-xs" style="width: 100px;">{% lang warehouse_title_quantity = 'Số lượng' %}</th>
                                    <th class="hidden-xs" style="width: 100px;">{% lang warehouse_title_date = 'Ngày' %}</th>
                                    <th class="hidden-xs" style="width: 100px;">{% lang warehouse_title_quantity = 'Số lượng' %}</th>
                                    <th class="hidden-xs" style="width: 100px;">{% lang warehouse_title_date = 'Ngày' %}</th>
                                </tr>
                            </thead>
                            <tbody>
                                {% set rowCount = warehouse.trackings|length %}
                                {% for tracking in warehouse.trackings %}
                                <tr>
                                    <td><span class="warehouse-no">{{ loop.index }}</span></td>
                                    <td>{{ tracking.getProductTitle }}</td>
                                    <td><input name="deposit[{{ tracking.getId }}][quantity]" type="number" class="form-control" /></td>
                                    <td>{{ tracking.unit.getTitle }}</td>
                                    {% hasperm 'warehouse/tracking/delete' %}
                                    <td><button data-url="{{ BASE_URL }}warehouse/deletetracking" data-id="{{ tracking.getId }}" data-callback="deleteWarehouseTracking" data-title="{{ tracking.getProductTitle }}" data-toggle="modal" data-target="#modal-confirm" tabindex=-1 title="{% lang noedit warehouse_btn_delete_row_title = 'Xoá hạng mục sản phẩm này' %}" type="button" class="btn btn-danger" data-message="{% lang warehouse_deposit_delete_message = 'Hạng mục bị xoá cũng sẽ bị xoá khỏi báo cáo. Nếu bạn chỉ muốn ẩn hạng mục này khỏi danh sách quản lý trong kho hàng, hãy sử dụng chức năng <b>vô hiệu hoá</b>.' %}"><i class="fa fa-close"></i></button></td>
                                    {% endperm %}
                                    {% set quantityTrackingItem = tracking.quantityTrackingItems|first %}
                                    <td class="hidden-xs">{{ quantityTrackingItem is empty?'':quantityTrackingItem.getQuantity }}</td>
                                    <td class="hidden-xs">{{ quantityTrackingItem is empty?'':(quantityTrackingItem.trackingTime.getDate)|date('d/m/Y') }}</td>
                                    {% set depositTrackingItem = tracking.depositTrackingItems|first %}
                                    <td class="hidden-xs">{{ depositTrackingItem is empty?'':depositTrackingItem.getDeposit }}</td>
                                    <td class="hidden-xs">{{ depositTrackingItem is empty?'':(depositTrackingItem.trackingTime.getDate)|date('d/m/Y') }}</td>
                                </tr>
                                {% endfor %}
                                {# New tracking #}
                                <tr>
                                    <td><span class="warehouse-no">{{ rowCount+1 }}</span></td>
                                    <td>
                                        <select data-closing-callback="initProductName" data-placeholder="{% lang warehouse_choose_product = 'Nhập tên hoặc mã nguyên vật liệu' %}" name="product_ids[]" style="width: 100%;" class="warehouse-tracking">
                                            <option></option>
                                        </select>
                                    </td>
                                    <td><input name="deposits[]" type="number" class="form-control" /></td>
                                    <td>
                                        <select data-placeholder="{% lang warehouse_tracking_unit_placeholder = 'Nhập đơn vị' %}" name="units[]" style="width: 100%" class="warehouse-tracking-unit">
                                            <option></option>
                                        </select>
                                    </td>
                                    <td colspan="5"><button type="button" class="warehouse-tracking-btn-add btn btn-info" title="{% lang warehouse_btn_add_product_title = 'Thêm sản phẩm cần nhập kho' %}"><i class="fa fa-plus"></i></button></td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan=9>
                                        <p class="inline help-block">{% lang product_quick_create_help = "Không tìm thấy trong danh sách lựa chọn ở trên?" %}</p>
                                        <button data-toggle="modal" data-target="#modal-warehouse-product" data-callback="warehouseCreateProduct" type="button" class="warehouse-product-btn-create inline btn btn-info"><i class="fa fa-plus"></i> {% lang warehouse_product_btn_quick_create = "Thêm nguyên vật liệu mới" %}</button>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 form-group">
                <label>{% lang warehouse_note = "Ghi chú" %}</label>
                <textarea rows=5 name="note" class="form-control" placeholder="{% lang warehouse_note_placeholder = 'Bạn cần ghi chú? Nhập nội dung tại đây...' %}"></textarea>
            </div>
        </div><!-- .box-body -->
        <div class="box-footer">
            <div class="pull-right btn-group">
                <a href="{{ MODULE_URL }}" class="btn btn-default"><i class="fa fa-reply"></i> {% lang global_back = "Quay lại" %}</a>
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
            </div>
            <p class="help-block"><i class="fa fa-exclamation-circle text-yellow"></i> {% lang warehouse_tracking_warning = 'Vui lòng cân nhắc kỹ trước khi muốn xoá những hạng mục trên. Những hạng mục bị xoá cũng sẽ bị xoá khỏi bảng báo cáo ghi nhận nhập hàng.' %}</p>
            <p class="help-block"><i class="fa fa-info-circle text-aqua"></i> {% lang warehouse_tracking_info = 'Tương tự, những hạng mục sản phẩm được thêm cũng sẽ được bổ sung vào danh mục ghi nhận nhập hàng trong báo cáo.' %}</p>
        </div>
    </div><!-- .box -->
</div>
</form>
{% endblock %}
{% block custom_js %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric-min.js"></script>
{% include 'partials/confirm.tpl' %}
{% include 'Warehouse/form.input.js.tpl' %}
{% include 'Warehouse/form.deposit.js.tpl' %}
{% include 'Warehouse/product.modal.tpl' %}
{% include 'Warehouse/product.modal.js.tpl' %}
{% endblock custom_js %}
