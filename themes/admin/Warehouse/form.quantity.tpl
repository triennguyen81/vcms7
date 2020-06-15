{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}assets/css/erp.css">
{% endblock %}
{% block header %}{% lang warehouse_quantity_header = 'Kiểm kê tồn kho' %}{% endblock %}
{% block body %}
<form id="frm-warehouse-quantity" action="{{ MODULE_URL }}quantity" method="post">
<input type="hidden" name="warehouse_id" value="{{ warehouse.getId }}" />
<div class="col-lg-12">
    <div class="box box-info">
        <div class="box-header">
            <div class="pull-right btn-group">
                <a href="{{ MODULE_URL }}" class="btn btn-default"><i class="fa fa-reply"></i> {% lang global_back = 'Quay lại' %}</a>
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
                    <div class="col-md-3 col-sm-6 col-xs-6" style="max-width: 220px;">
                        <label>{% lang warehouse_quantity_date = 'Ngày ghi nhận' %}</label>
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-calendar"></i>
                            </div>
                           <input type="text" placeholder="{% lang noedit warehouse_date_today = 'Hôm nay' %}" class="date-picker form-control" name="date" />
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <table class="vs-table vs-table-bordered table table-responsive table-hover table-striped" style="max-width: 1000px;">
                            <thead>
                                <tr>
                                    <th style="width: 30px;" rowspan=2>{% lang warehouse_no = 'STT' %}
                                    <th rowspan=2>{% lang warehouse_product = 'Sản phẩm' %}</th>
                                    <th style="width: 120px;" rowspan=2>{% lang warehouse_title_quantity = 'Số lượng' %}</th>
                                    <th style="width: 180px;" rowspan=2>{% lang warehouse_unit = 'Đơn vị tính' %}</th>
                                    {% hasperm 'warehouse/tracking/delete' %}
                                    <th style="width: 50px;" rowspan=2>&nbsp;</th>
                                    {% endperm %}
                                    <th class="hidden-xs" colspan=2>{% lang warehouse_latest_input_quantity = 'Kiểm kê gần nhất' %}</th>
                                    <th class="hidden-xs" colspan=2>{% lang warehouse_latest_inventory = 'Tồn kho hệ thống' %}</th>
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
                                    <td><span class="warehouse-tracking-no">{{ loop.index }}</span></td>
                                    <td>{{ tracking.getProductTitle }}</td>
                                    <td><input min="0" name="trackings[{{ tracking.getId }}][quantity]" type="number" class="form-control" /></td>
                                    <td>{{ tracking.unit.getTitle }}</td>
                                    {% hasperm 'warehouse/tracking/delete' %}
                                    <td><button data-url="{{ BASE_URL }}warehouse/deletetracking" data-id="{{ tracking.getId }}" data-callback="deleteWarehouseTracking" data-title="{{ tracking.getProductTitle }}" data-toggle="modal" data-target="#modal-confirm" tabindex=-1 title="{% lang noedit warehouse_btn_delete_row_title = 'Xoá hạng mục sản phẩm này' %}" type="button" class="btn btn-danger" data-message="{% lang warehouse_deposit_delete_message = 'Hạng mục bị xoá cũng sẽ bị xoá khỏi báo cáo. Nếu bạn chỉ muốn ẩn hạng mục này khỏi danh sách quản lý trong kho hàng, hãy sử dụng chức năng <b>vô hiệu hoá</b>.' %}"><i class="fa fa-close"></i></button></td>
                                    {% endperm %}
                                    {% set quantityTrackingItem = tracking.quantityTrackingItems|first %}
                                    <td class="hidden-xs">{{ quantityTrackingItem is empty?'':quantityTrackingItem.getQuantity }}</td>
                                    <td class="hidden-xs">{{ quantityTrackingItem is empty?'':(quantityTrackingItem.trackingTime.getDate)|date('d/m/Y') }}</td>
                                    {% set inventoryTrackingItem = tracking.inventoryTrackingItems|first %}
                                    <td class="hidden-xs">{{ inventoryTrackingItem is empty?'':inventoryTrackingItem.getInventory }}</td>
                                    <td class="hidden-xs">{{ inventoryTrackingItem is empty?'':(inventoryTrackingItem.trackingTime.getDate)|date('d/m/Y') }}</td>
                                </tr>
                                {% endfor %}
                                {# New tracking #}
                                <tr>
                                    <td>
                                        <span class="warehouse-tracking-no">{{ rowCount+1 }}</span>
                                        <input type="hidden" name="tracking_ids[]" />
                                    </td>
                                    <td>
                                        <select data-closing-callback="initProductName" data-placeholder="{% lang warehouse_choose_product = 'Nhập tên hoặc mã sản phẩm' %}" name="product_ids[]" style="width: 100%;" class="warehouse-tracking">
                                            <option></option>
                                        </select>
                                    </td>
                                    <td><input min="0" name="quantities[]" type="number" class="form-control" /></td>
                                    <td>
                                        <select data-placeholder="{% lang noedit warehouse_choose_unit = 'Nhập tên đơn vị' %}" name="units[]" style="width: 100%" class="warehouse-tracking-unit">
                                            <option></option>
                                        </select>
                                    </td>
                                    <td colspan="5"><button type="button" class="warehouse-tracking-btn-add btn btn-info" title="{% lang warehouse_btn_add_product_title = 'Thêm sản phẩm cần nhập kho' %}"><i class="fa fa-plus"></i></button></td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="9">
                                        <p class="inline help-block">{% lang product_quick_create_help = 'Không tìm thấy trong danh sách lựa chọn ở trên?' %}</p>
                                        <button data-toggle="modal" data-target="#modal-warehouse-product" data-callback="warehouseCreateProduct" type="button" class="warehouse-product-btn-create inline btn btn-info"><i class="fa fa-plus"></i> {% lang warehouse_product_btn_quick_create = 'Thêm sản phẩm mới' %}</button>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 form-group">
                <label>{% lang warehouse_note = 'Ghi chú' %}</label>
                <textarea rows=5 name="note" class="form-control" placeholder="{% lang warehouse_note_placeholder = 'Bạn cần ghi chú? Nhập nội dung tại đây...' %}"></textarea>
            </div>
        </div><!-- .box-body -->
        <div class="box-footer">
            <div class="pull-right btn-group">
                <a href="{{ MODULE_URL }}" class="btn btn-default"><i class="fa fa-reply"></i> {% lang global_back = 'Quay lại' %}</a>
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
            </div>
            <p class="help-block"><i class="fa fa-exclamation-circle text-yellow"></i> Vui lòng cân nhắc kỹ trước khi muốn xoá những hạng mục trên. Những hạng mục bị xoá cũng sẽ bị xoá khỏi bảng báo cáo ghi nhận nhập hàng.</p>
        </div>
    </div><!-- .box -->
</div>
</form>
{% endblock %}
{% block custom_js %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric-min.js"></script>
{% include 'partials/modal.confirm.tpl' %}
{% include 'Warehouse/form.input.js.tpl' %}
{% include 'Warehouse/form.quantity.js.tpl' %}
{% endblock custom_js %}
