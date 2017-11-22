<table class="vs-table vs-table-bordered table table-hover table-striped" style="max-width: 1000px;">
    <thead>
        <tr>
            <th style="width: 30px;">{% lang pos_no = "STT" %}
            <th>{% lang warehouse_tracking = 'Nguyên vật liệu' %}</th>
            <th style="width: 80px;">{% lang warehouse_tracking_unit = 'Đơn vị tính' %}</th>
            {% set weekdays = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] %}
            {% for d in weekdays %}
            <th style="width: 80px;">{{ d|date('l') }}</th>
            {% endfor %}
            <th style="width: 50px;">&nbsp;</th>
        </tr>
    </thead>
    <tbody>
        {% set targetRowCount = warehouse.getId?(trackings|length):0 %}
        {% for tracking in trackings %}
        <tr>
            <td class="target-weekdays-no">{{ loop.index }}</td>
            <td>{{ tracking.getProductTitle }}</td>
            <td>{{ tracking.unit.getTitle }}</td>
            <td><input data-tracking-id="{{ tracking.getId }}" data-id="{{ tracking.weekdaysTarget.getId }}" data-day='monday' value="{{ tracking.weekdaysTarget.getMonday }}" type="number" class="warehouse-target-autosave form-control" min="0" /></td>
            <td><input data-tracking-id="{{ tracking.getId }}" data-id="{{ tracking.weekdaysTarget.getId }}" data-day='tuesday' value="{{ tracking.weekdaysTarget.getTuesday }}" type="number" class="warehouse-target-autosave form-control" min="0" /></td>
            <td><input data-tracking-id="{{ tracking.getId }}" data-id="{{ tracking.weekdaysTarget.getId }}" data-day='wednesday' value="{{ tracking.weekdaysTarget.getWednesday }}" type="number" class="warehouse-target-autosave form-control" min="0" /></td>
            <td><input data-tracking-id="{{ tracking.getId }}" data-id="{{ tracking.weekdaysTarget.getId }}" data-day='thursday' value="{{ tracking.weekdaysTarget.getThursday }}" type="number" class="warehouse-target-autosave form-control" min="0" /></td>
            <td><input data-tracking-id="{{ tracking.getId }}" data-id="{{ tracking.weekdaysTarget.getId }}" data-day='friday' value="{{ tracking.weekdaysTarget.getFriday }}" type="number" class="warehouse-target-autosave form-control" min="0" /></td>
            <td><input data-tracking-id="{{ tracking.getId }}" data-id="{{ tracking.weekdaysTarget.getId }}" data-day='saturday' value="{{ tracking.weekdaysTarget.getSaturday }}" type="number" class="warehouse-target-autosave form-control" min="0" /></td>
            <td><input data-tracking-id="{{ tracking.getId }}" data-id="{{ tracking.weekdaysTarget.getId }}" data-day='sunday' value="{{ tracking.weekdaysTarget.getSunday }}" type="number" class="warehouse-target-autosave form-control" min="0" /></td>
            <td><button data-type="weekday" id="target-weekday-{{ tracking.getId }}" data-target="target-day-{{ tracking.getId }}" data-product-id="{{ tracking.getProductId }}" data-id="{{ tracking.getId }}" title="{% lang warehouse_btn_delete_target_title = 'Xoá chỉ tiêu cho nguyên liệu này' %}" type="button" class="warehouse-target-btn-delete btn btn-danger"><i class="fa fa-close"></i></button></td>
        </tr>
        {% endfor %}
        <tr>
            <td class="target-weekdays-no">{{ targetRowCount+1 }}</td>
            <td>
                <select name="target_weekdays[product_ids][]" style="width: 100%;" class="warehouse-select-product warehouse-select-product-weekday">
                    <option value="" selected>{% lang warehouse_target_choose_product = 'Nhập tên hoặc mã nguyên liệu' %}</option>
                </select>
            </td>
            <td>
                <select data-placeholder="{% lang warehouse_tracking_unit_placeholder = 'Nhập đơn vị' %}" name="target_weekdays[units][]" style="width: 100%" class="warehouse-tracking-unit">
                    <option></option>
                </select>
            </td>
            {% for d in weekdays %}
            <td><input type="number" name="target_weekdays[{{ (d|date('l'))|lower }}][]" class="form-control" min="0" /></td>
            {% endfor %}
            <td><button data-type="weekdays" title="{% lang warehouse_btn_add_target_title = 'Thêm chỉ tiêu nguyên liệu cho kho hàng' %}" type="button" class="warehouse-target-btn-add btn btn-info"><i class="fa fa-plus"></i></button></td>
        </tr>
    </tbody>
    <tfoot>
        <tr>
            <td colspan=3 align="right">
                <p class="inline help-block">{% lang product_quick_create_help = "Không tìm thấy trong danh sách lựa chọn ở trên?" %}</p>
                <button data-toggle="modal" data-target="#modal-product" data-callback="targetWeekDayCreateProduct" type="button" class="inline btn btn-info"><i class="fa fa-plus"></i> {% lang product_btn_quick_create = "Thêm sản phẩm mới" %}</button>
            </td>
            <td colspan=8>&nbsp;</td>
        </tr>
    </tfoot>
</table>
