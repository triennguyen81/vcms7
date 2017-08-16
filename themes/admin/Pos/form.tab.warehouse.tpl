<div class="row">
    <div class="col-lg-8">
        <p class="help-block">{% lang pos_warehouse_help = 'Chọn sản phẩm và nhập vào số lượng hàng cần nhập kho, đơn vị tính ở thời điểm hiện tại.
            Thông tin mà bạn nhập tại đây cũng sẽ là danh mục nguyên vật liệu được thiết lập để nhập và kiểm kê tồn kho sau này.
            Lưu ý rằng những gì bạn nhập tại đây sẽ được ghi nhận tại thời điểm bạn cập nhật cửa hàng.' %}</p>
        <div class="form-group">
            <input id="sync-deposit-quantity" value="1" type="checkbox" class="minimal" /> {% lang pos_warehouse_synchronize_deposit_quantity = 'Đồng bộ nhập kho với tồn kho' %}
        </div>
        <table class="table table-responsive table-hover table-striped" style="max-width: 800px;">
            <thead>
                <tr>
                    <th style="width: 30px;">{% lang pos_no = "STT" %}
                    <th>{% lang pos_warehouse_product = 'Sản phẩm' %}</th>
                    <th style="width: 120px;">{% lang pos_warehouse_deposit = 'Số lượng nhập' %}</th>
                    <th style="width: 120px;">{% lang pos_warehouse_quantity = 'Tồn kho' %}</th>
                    <th style="width: 180px;">{% lang pos_warehouse_unit = 'Đơn vị tính' %}</th>
                    <th style="width: 50px;">&nbsp;</th>
                </tr>
            </thead>
            <tbody>
                {% set warehouseRowCount = pos.warehouse.trackings|length %}
                {% for tracking in pos.warehouse.trackings %}
                <tr>
                    <td>
                        <span class="warehouse-no">{{ loop.index }}</span>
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
                    <td>&nbsp;</td>
                </tr>
                {% endfor %}
                <tr>
                    <td class="warehouse-no">
                        <span class="warehouse-no">{{ warehouseRowCount+1 }}</span>
                        <input type="hidden" name="warehouse[tracking_ids][]" />
                    </td>
                    <td>
                        <select name="warehouse[product_ids][]" style="width: 100%;" class="warehouse-product">
                            <option value="" selected>{% lang pos_target_choose_product = 'Nhập tên hoặc mã sản phẩm' %}</option>
                        </select>
                    </td>
                    <td><input name="warehouse[deposits][]" type="number" class="warehouse-deposit form-control" /></td>
                    <td><input name="warehouse[quantities][]" type="number" class="warehouse-quantity form-control" /></td>
                    <td><select name="warehouse[units][]" style="width: 100%" class="warehouse-product-unit">
                        <option value="">{% lang product_unit_select = 'Nhập đơn vị' %}</option>
                        {% for unit in productUnits %}
                        <option value="{{ unit.getId }}">{{ unit.getTitle }}</option>
                        {% endfor %}
                    </select></td>
                    <td><button title="{% lang noedit pos_btn_add_product_title = 'Thêm sản phẩm cần nhập kho' %}" type="button" class="btn-product-add btn btn-info"><i class="fa fa-plus"></i></button></td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan=5>
                        <p class="inline help-block">{% lang product_quick_create_help = "Không tìm thấy trong danh sách lựa chọn ở trên?" %}</p>
                        <button data-toggle="modal" data-target="#modal-product" data-callback="warehouseCreateProduct" type="button" class="inline btn btn-info"><i class="fa fa-plus"></i> {% lang product_btn_quick_create = "Thêm sản phẩm mới" %}</button>
                    </td>
                </tr>
            </tfoot>
        </table>
        <div class="form-group">
            <label>{% lang warehouse_note = 'Ghi chú' %}</label>
            <textarea style="max-width: 600px;" rows=5 name="warehouse[note]" class="form-control" placeholder="{% lang warehouse_note_placeholder = 'Bạn cần ghi chú? Nhập nội dung tại đây...' %}"></textarea>
        </div>
    </div>
</div>
