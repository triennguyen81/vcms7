{% extends 'layout.tpl' %}
{% block header %}{% lang warehouse_deposit_header = 'Nhập hàng vào kho' %}{% endblock %}
{% block body %}
<form id="frm-warehouse-deposit" action="{{ MODULE_URL }}deposit" method="post">
<input type="hidden" name="warehouse_id" value="{{ warehouse.getId }}" />
<div class="col-lg-12" style="width: 1240px">
    <div class="box box-info">
        <div class="box-header">
            <div class="pull-right btn-group">
                <a href="{{ MODULE_URL }}" class="btn btn-default"><i class="fa fa-reply"></i> {% lang global_back = "Quay lại" %}</a>
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_update = "Cập nhật" %}</button>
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
                        <label>{% lang warehouse_deposit_date = 'Ngày nhập hàng' %}</label>
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-calendar"></i>
                            </div>
                           <input type="text" placeholder="{% lang noedit warehouse_deposit_today = "Hôm nay" %}" class="datepicker form-control" name="date" />
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 col-xs-6">
                        <label>{% lang warehouse_deposit_deliver = 'Người giao hàng' %}</label>
                        <div class="input-group">
                            <select name="deliver_id" style="width: 200px;" class="warehouse-deliver">
                            </select>
                            <span class="input-group-btn inline">
                                <button data-toggle="modal" data-target="#modal-profile" data-callback="warehouseCreateProfile"  type="button" class="btn btn-info">{% lang profile_btn_quick_create = 'Thêm người giao hàng' %}</button>
                            </span>
                        </div>
                        <p class="help-block">{% lang profile_btn_quick_create_help = 'Bấm thêm người giao hàng nếu không tìm thấy trong danh sách.' %}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <table class="table table-responsive table-hover table-striped" style="max-width: 1000px;">
                            <thead>
                                <tr>
                                    <th style="width: 30px;" rowspan=2>{% lang warehouse_no = "STT" %}
                                    <th rowspan=2>{% lang warehouse_product = 'Sản phẩm' %}</th>
                                    <th style="width: 120px;" rowspan=2>{% lang warehouse_title_quantity = 'Số lượng' %}</th>
                                    <th style="width: 180px;" rowspan=2>{% lang warehouse_unit = 'Đơn vị tính' %}</th>
                                    <th style="width: 50px;" rowspan=2>&nbsp;</th>
                                    <th colspan=2>{% lang warehouse_latest_input_quantity = 'Ghi nhận tồn gần nhất' %}</th>
                                    <th colspan=2>{% lang warehouse_latest_input_deposit = 'Lần nhập hàng gần nhất' %}</th>
                                </tr>
                                <tr>
                                    <th style="width: 100px;">{% lang warehouse_title_quantity = 'Số lượng' %}</th>
                                    <th style="width: 100px;">{% lang warehouse_title_date = 'Ngày' %}</th>
                                    <th style="width: 100px;">{% lang warehouse_title_quantity = 'Số lượng' %}</th>
                                    <th style="width: 100px;">{% lang warehouse_title_date = 'Ngày' %}</th>
                                </tr>
                            </thead>
                            <tbody>
                                {% set rowCount = warehouse.trackings|length %}
                                {% for tracking in warehouse.trackings %}
                                <tr>
                                    <td>
                                        <span class="warehouse-no">{{ loop.index }}</span>
                                        <input type="hidden" name="tracking_ids[]" value="{{ tracking.getId }}" />
                                    </td>
                                    <td>{{ tracking.getProductTitle }}
                                        <input type="hidden" name="product_ids[]" />
                                    </td>
                                    <td><input name="deposits[]" type="number" class="form-control" /></td>
                                    <td>{{ tracking.unit.getTitle }}
                                        <input type="hidden" name="units[]" />
                                    </td>
                                    <td><button data-url="{{ BASE_URL }}warehouse/deletetracking" data-id="{{ tracking.getId }}" data-callback="deleteWarehouseTracking" data-title="{{ tracking.getProductTitle }}" data-toggle="modal" data-target="#modal-confirm" tabindex=-1 title="{% lang noedit warehouse_btn_delete_row_title = 'Xoá hạng mục sản phẩm này' %}" type="button" class="btn btn-danger" data-message="{% lang warehouse_deposit_delete_message = 'Hạng mục bị xoá cũng sẽ bị xoá khỏi báo cáo. Nếu bạn chỉ muốn ẩn hạng mục này khỏi danh sách quản lý trong kho hàng, hãy sử dụng chức năng <b>vô hiệu hoá</b>.' %}"><i class="fa fa-close"></i></button></td>
                                    {% set quantityTrackingItem = tracking.quantityTrackingItems|first %}
                                    <td>{{ quantityTrackingItem is empty?'':quantityTrackingItem.getQuantity }}</td>
                                    <td>{{ quantityTrackingItem is empty?'':(quantityTrackingDaty.trackingTime.getDate)|date('d/m/Y') }}</td>
                                    {% set depositTrackingItem = tracking.depositTrackingItems|first %}
                                    <td>{{ depositTrackingItem is empty?'':depositTrackingItem.getDeposit }}</td>
                                    <td>{{ depositTrackingItem is empty?'':(depositTrackingItem.trackingTime.getDate)|date('d/m/Y') }}</td>
                                </tr>
                                {% endfor %}
                                {# New tracking #}
                                <tr>
                                    <td>
                                        <span class="warehouse-no">{{ rowCount+1 }}</span>
                                        <input type="hidden" name="tracking_ids[]" />
                                    </td>
                                    <td>
                                        <select name="product_ids[]" style="width: 100%;" class="warehouse-tracking">
                                            <option value="" selected>{% lang warehouse_choose_product = 'Nhập tên hoặc mã sản phẩm' %}</option>
                                        </select>
                                    </td>
                                    <td><input name="deposits[]" type="number" class="form-control" /></td>
                                    <td>
                                        <select name="units[]" style="width: 100%" class="warehouse-tracking-unit">
                                        </select>
                                    </td>
                                    <td colspan="5"><button type="button" class="btn-warehouse-tracking-add btn btn-info" title="{% lang warehouse_btn_add_product_title = 'Thêm sản phẩm cần nhập kho' %}"><i class="fa fa-plus"></i></button></td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan=9>
                                        <p class="inline help-block">{% lang product_quick_create_help = "Không tìm thấy trong danh sách lựa chọn ở trên?" %}</p>
                                        <button data-toggle="modal" data-target="#modal-product" data-callback="warehouseCreateProduct" type="button" class="inline btn btn-info"><i class="fa fa-plus"></i> {% lang product_btn_quick_create = "Thêm sản phẩm mới" %}</button>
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
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_update = "Cập nhật" %}</button>
            </div>
            <p class="help-block"><i class="fa fa-info-circle text-aqua"></i> <b>Tồn kho</b>: Check chọn để cập nhật số lượng nhập kho vào tồn kho.</p>
            <p class="help-block"><i class="fa fa-exclamation-circle text-yellow"></i> Vui lòng cân nhắc kỹ trước khi muốn xoá những hạng mục trên. Những hạng mục bị xoá cũng sẽ bị xoá khỏi bảng báo cáo ghi nhận nhập hàng.</p>
            <p class="help-block"><i class="fa fa-info-circle text-aqua"></i> Tương tự, những hạng mục sản phẩm được thêm cũng sẽ được bổ sung vào danh mục ghi nhận nhập hàng trong báo cáo.</p>
        </div>
    </div><!-- .box -->
</div>
</form>
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% include 'Warehouse/input.js.tpl' %}
{% include 'Warehouse/form.deposit.js.tpl' %}
{% include 'Product/Form/modal.tpl' %}
{% include 'Product/Form/modal.js.tpl' %}
{% endblock custom_js %}
