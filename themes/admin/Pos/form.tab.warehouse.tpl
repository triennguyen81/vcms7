<div class="row">
    <div class="col-lg-12">
        <p class="help-block">{% lang pos_warehouse_help = 'Chọn nguyên vật liệu và nhập vào số lượng hàng cần nhập kho, đơn vị tính tương ứng.
            Thông tin mà bạn nhập tại đây cũng sẽ là danh mục nguyên vật liệu được thiết lập để nhập và kiểm kê tồn kho sau này.' %}</p>
        <div class="row">
            <div class="col-md-3 col-sm-6 col-xs-6 form-group" style="max-width: 220px;">
                <label>{% lang warehouse_deposit_date = 'Ngày nhập hàng' %}</label>
                <div class="input-group">
                    <div class="input-group-addon">
                        <i class="fa fa-calendar"></i>
                    </div>
                   <input type="text" placeholder="{% lang noedit warehouse_deposit_today = "Hôm nay" %}" class="datepicker form-control" name="warehouse[date]" />
                </div>
            </div>
            <div class="col-md-8 col-sm-12 col-xs-8">
                <label>{% lang warehouse_deposit_deliver = 'Người giao hàng' %}</label>
                <div class="input-group">
                    <select data-placeholder="{% lang warehouse_select_deliver = 'Nhập tên người giao hàng' %}" name="warehouse[deliver_id]" style="width: 200px;" class="warehouse-deliver">
                        <option></option>
                    </select>
                    <span class="input-group-btn inline">
                        <button data-toggle="modal" data-target="#modal-profile" data-callback="warehouseCreateProfile"  type="button" class="btn-add-profile btn btn-info">{% lang profile_btn_quick_create = 'Thêm người giao hàng' %}</button>
                    </span>
                </div>
                <p class="help-block">{% lang profile_btn_quick_create_help = 'Bấm thêm người giao hàng nếu không tìm thấy trong danh sách.' %}</p>
            </div>
        </div>
        <div class="form-group">
            <label>{% lang pos_warehouse_synchronize_deposit_quantity = 'Đồng bộ nhập kho với tồn kho' %}</label>
            <div class="checkbox">
                <input id="sync-deposit-quantity" value="1" type="checkbox" class="minimal" /> {% lang pos_warehouse_synchronize_deposit_quantity_help = 'Tự động nhập số tồn khi bạn nhập số lượng nhập kho' %}
            </div>
        </div>
        <table class="table table-responsive table-hover table-striped" style="max-width: 1000px;">
            <thead>
                <tr>
                    <th style="width: 30px;" rowspan="2">{% lang warehouse_no = "STT" %}
                    <th rowspan=2>{% lang warehouse_product = 'Sản phẩm' %}</th>
                    <th style="width: 120px;" rowspan="2">{% lang warehouse_deposit = 'Nhập kho' %}</th>
                    <th style="width: 120px;" rowspan="2">{% lang warehouse_quantity = 'Tồn kho' %}</th>
                    <th style="width: 180px;" rowspan="2">{% lang warehouse_unit = 'Đơn vị tính' %}</th>
                    <th style="width: 50px;" rowspan=2>&nbsp;</th>
                    {% if pos.getId %}
                    <th colspan=2>{% lang warehouse_latest_input_quantity = 'Ghi nhận tồn gần nhất' %}</th>
                    <th colspan=2>{% lang warehouse_latest_input_deposit = 'Lần nhập hàng gần nhất' %}</th>
                    {% endif %}
                </tr>
                {% if pos.getId %}
                <tr>
                    <th style="width: 100px;">{% lang warehouse_title_quantity = 'Số lượng' %}</th>
                    <th style="width: 100px;">{% lang warehouse_title_date = 'Ngày' %}</th>
                    <th style="width: 100px;">{% lang warehouse_title_quantity = 'Số lượng' %}</th>
                    <th style="width: 100px;">{% lang warehouse_title_date = 'Ngày' %}</th>
                </tr>
                {% endif %}
            </thead>
            <tbody>
                {% set warehouseRowCount = pos.warehouse.trackings|length %}
                {% for tracking in pos.warehouse.trackings %}
                <tr>
                    <td>
                        <span class="warehouse-tracking-no">{{ loop.index }}</span>
                        <input type="hidden" name="warehouse[tracking_ids][]" value="{{ tracking.getId }}" />
                    </td>
                    <td>{{ tracking.getProductTitle }}
                        <input type="hidden" name="warehouse[product_ids][]" value="{{ tracking.getProductId }}" />
                    </td>
                    <td><input name="warehouse[deposits][]" type="number" class="warehouse-deposit form-control" /></td>
                    <td><input name="warehouse[quantities][]" type="number" class="warehouse-quantity form-control" /></td>
                    <td>{{ tracking.unit.getTitle }}
                        <input type="hidden" name="warehouse[units][]" value="{{ tracking.unit.getId }}" />
                    </td>
                    <td><button data-url="{{ BASE_URL }}warehouse/deletetracking" data-id="{{ tracking.getId }}" data-callback="deleteWarehouseTracking" data-title="{{ tracking.getProductTitle }}" data-toggle="modal" data-target="#modal-confirm" tabindex=-1 title="{% lang noedit warehouse_btn_delete_row_title = 'Xoá hạng mục sản phẩm này' %}" type="button" class="btn btn-danger" data-message="{% lang warehouse_deposit_delete_message = 'Hạng mục bị xoá cũng sẽ bị xoá khỏi báo cáo. Nếu bạn chỉ muốn ẩn hạng mục này khỏi danh sách quản lý trong kho hàng, hãy sử dụng chức năng <b>vô hiệu hoá</b>.' %}"><i class="fa fa-close"></i></button></td>
                    {% set quantityTrackingItem = tracking.quantityTrackingItems|first %}
                    <td>{{ quantityTrackingItem is empty?'':quantityTrackingItem.getQuantity }}</td>
                    <td>{{ quantityTrackingItem is empty?'':(quantityTrackingDaty.getDate)|date('d/m/Y') }}</td>
                    {% set depositTrackingItem = tracking.depositTrackingItems|first %}
                    <td>{{ depositTrackingItem is empty?'':depositTrackingItem.getDeposit }}</td>
                    <td>{{ depositTrackingItem is empty?'':(depositTrackingItem.getDate)|date('d/m/Y') }}</td>
                </tr>
                {% endfor %}
                <tr>
                    <td>
                        <span class="warehouse-tracking-no">{{ warehouseRowCount+1 }}</span>
                        <input type="hidden" name="warehouse[tracking_ids][]" />
                    </td>
                    <td>
                        <select data-placeholder="{% lang pos_warehouse_choose_product = 'Nhập tên hoặc mã sản phẩm' %}" name="warehouse[product_ids][]" style="width: 100%;" class="warehouse-tracking">
                            <option></option>
                        </select>
                    </td>
                    <td><input name="warehouse[deposits][]" type="number" class="warehouse-deposit form-control" /></td>
                    <td><input name="warehouse[quantities][]" type="number" class="warehouse-quantity form-control" /></td>
                    <td><select data-placeholder="{% lang product_unit_select = 'Nhập đơn vị' %}" name="warehouse[units][]" style="width: 100%" class="warehouse-tracking-unit">
                        <option value=""></option>
                    </select></td>
                    <td><button title="{% lang noedit pos_btn_add_product_title = 'Thêm sản phẩm cần nhập kho' %}" type="button" class="warehouse-tracking-btn-add btn btn-info"><i class="fa fa-plus"></i></button></td>
                    {% if pos.getId %}<td colspan="4"></td>{% endif %}
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan=5>
                        <p class="inline help-block">{% lang warehouse_product_quick_create_help = "Không tìm thấy trong danh sách lựa chọn ở trên?" %}</p>
                        <button data-toggle="modal" data-target="#modal-product" data-callback="warehouseCreateProduct" type="button" class="inline btn btn-info"><i class="fa fa-plus"></i> {% lang warehouse_product_btn_quick_create = "Thêm sản phẩm mới" %}</button>
                    </td>
                    {% if pos.getId %}<td colspan="4"></td>{% endif %}
                </tr>
            </tfoot>
        </table>
        <div class="form-group">
            <label>{% lang warehouse_note = 'Ghi chú' %}</label>
            <textarea style="max-width: 600px;" rows=5 name="warehouse[note]" class="form-control" placeholder="{% lang warehouse_note_placeholder = 'Bạn cần ghi chú? Nhập nội dung tại đây...' %}"></textarea>
        </div>
    </div>
</div>
