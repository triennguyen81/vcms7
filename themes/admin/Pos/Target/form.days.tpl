{% set totalDays = dateRange.getTotalDays %}
{% set settingTotalDays = SETTING.s('pos_target_days_total_view',31) %}
{% if totalDays > settingTotalDays %}
<div class="alert alert-warning alert-dismissible">
	<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
	<h4><i class="icon fa fa-warning"></i> {% lang global_warning = 'Lưu ý' %}</h4>
	<p>{% lang pos_target_overdays_warning = 'Hệ thống chỉ hiển thị tối đa %d ngày để thiết lập chỉ tiêu theo ngày.' settingTotalDays %}</p>
</div>
{% endif %}
<table class="table table-responsive table-hover table-striped" style="max-width: {{ (totalDays > settingTotalDays?settingTotalDays:totalDays)*70+380 }}px">
    <thead>
        <tr>
            <th style="width: 30px;">{% lang global_number = "STT" %}
            <th style="width: 150px">{% lang pos_target_product = 'Sản phẩm' %}</th>
			{% set dates = dateRange.toArray(settingTotalDays, false) %}
            {% for date in dates %}
            <th style="width: 70px;">{{ date.format('m/d') }}</th>
            {% endfor %}
            <th style="width: 50px;">&nbsp;</th>
        </tr>
    </thead>
    <tbody>
        {% set targetRowCount = pos.getId?(pos.targets|length):0 %}
        {% for target in pos.targets %}
        <tr>
            <td class="target-days-no">{{ loop.index }}</td>
            <td>{{ target.getProductTitle }}</td>
			{% for date in dates %}
            <td><input data-id="{{ target.getId }}" data-date='{{ date.format('Y-m-d') }}' value="{{ target.dayQuantity(date) }}" type="number" class="target-day-autosave form-control" min="0" /></td>
			{% endfor %}
            <td><button data-type="day" id="target-day-{{ target.getId }}" data-target="target-weekday-{{ target.getId }}" data-id="{{ target.getId }}" title="{% lang pos_btn_delete_target_title = 'Xoá chỉ tiêu cho sản phẩm này' %}" type="button" class="pos-target-btn-delete btn btn-danger"><i class="fa fa-close"></i></button></td>
        </tr>
        {% endfor %}
        <tr>
            <td class="target-days-no">{{ targetRowCount+1 }}</td>
            <td>
                <select name="target_days[product_ids][]" style="width: 100%;" class="pos-select-product pos-select-product-day">
                    <option value="" selected>{% lang pos_target_choose_product = 'Nhập tên hoặc mã sản phẩm' %}</option>
                </select>
            </td>
            {% for date in dates %}
            <td>
			{% if date.isLater(today) %}
				<input type="number" name="target_days[{{ date.format('Y-m-d') }}][]" class="form-control" min="0" />
			{% else %}0{% endif %}
			</td>
            {% endfor %}
            <td><button data-type="days" data-title="{% lang pos_btn_add_target_title = 'Thêm chỉ tiêu sản phẩm cho cửa hàng' %}" type="button" class="pos-target-btn-add btn btn-info"><i class="fa fa-plus"></i></button></td>
        </tr>
    </tbody>
    <tfoot>
        <tr>
            <td colspan=8>
                <p class="inline help-block">{% lang product_quick_create_help = "Không tìm thấy trong danh sách lựa chọn ở trên?" %}</p>
                <button data-toggle="modal" data-target="#modal-product" data-callback="targetDayCreateProduct" type="button" class="inline btn btn-info"><i class="fa fa-plus"></i> {% lang product_btn_quick_create = "Thêm sản phẩm mới" %}</button>
            </td>
            <td colspan=8>&nbsp;</td>
        </tr>
    </tfoot>
</table>
