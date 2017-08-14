<div class="row">
    <div class="col-lg-8">
        <p class="help-block">{% lang pos_warehouse_help = 'Chọn sản phẩm và nhập vào số lượng hàng tồn kho, đơn vị tính ở thời điểm hiện tại.' %}</p>
        <table class="table table-responsive table-hover table-striped">
            <thead>
                <tr>
                    <th style="width: 30px;">{% lang pos_no = "STT" %}
                    <th>{% lang pos_warehouse_product = 'Sản phẩm' %}</th>
                    <th style="width: 120px;">{% lang pos_warehouse_quantity = 'Số lượng' %}</th>
                    <th style="width: 180px;">{% lang pos_warehouse_unit = 'Đơn vị tính' %}</th>
                    <th style="width: 50px;">&nbsp;</th>
                </tr>
            </thead>
            <tbody>
                {% for tracking in pos.warehouse.trackings %}
                <tr>
                    <td class="warehouse-no">{{ loop.index }}</td>
                    <td>
                        <select name="warehouse[product_ids][]" style="width: 100%;" class="warehouse-product">
                            <option value="{{ tracking.getProductId }}" selected>{{ tracking.getProductTitle }}</option>
                        </select>
                    </td>
                    <td><input name="warehouse[quantity][]" type="number" class="form-control" /></td>
                    <td><select name="warehouse[unit][]" style="width: 100%" class="warehouse-product-unit">
                        <option value="{{ tracking.getUnitId }}" selected>{{ tracking.unit.getTitle }}</option>
                    </select></td>
                    <td><button title="{% lang pos_btn_delete_product_title = 'Xoá sản phẩm này' %}" type="button" class="btn-product-delete btn btn-danger"><i class="fa fa-close"></i></button></td>
                </tr>
                {% endfor %}
                <tr>
                    <td class="warehouse-no">1</td>
                    <td>
                        <select name="warehouse[product_ids][]" style="width: 100%;" class="warehouse-product">
                            <option value="" selected>{% lang pos_target_choose_product = 'Nhập tên hoặc mã sản phẩm' %}</option>
                        </select>
                    </td>
                    <td><input name="warehouse[quantity][]" type="number" class="form-control" /></td>
                    <td><select name="warehouse[unit][]" style="width: 100%" class="warehouse-product-unit">
                        {% for unit in productUnits %}
                        <option value="{{ unit.getId }}">{{ unit.getTitle }}</option>
                        {% endfor %}
                    </select></td>
                    <td><button title="{% lang pos_btn_add_product_title = 'Thêm sản phẩm cần nhập kho' %}" type="button" class="btn-product-add btn btn-info"><i class="fa fa-plus"></i></button></td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan=2 align="right">
                        <p class="inline help-block">{% lang product_quick_create_help = "Không tìm thấy trong danh sách lựa chọn ở trên?" %}</p>
                        <button data-toggle="modal" data-target="#modal-product" data-callback="warehouseCreateProduct" type="button" class="inline btn btn-info"><i class="fa fa-plus"></i> {% lang product_btn_quick_create = "Thêm sản phẩm mới" %}</button>
                    </td>
                    <td colspan=8>&nbsp;</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
