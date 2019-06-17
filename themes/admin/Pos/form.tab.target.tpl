<div class="row">
    <div class="col-lg-12">
        <p class="help-block">{% lang pos_target_help = 'Thiết lập chỉ tiêu bằng cách nhập vào tên sản phẩm và điền vào số lượng muốn thiết lập theo ngày tương ứng.' %}</p>
        <div class="table-responsive">
            <table class="table table-hover table-striped" style="max-width: 1000px;">
                <thead>
                    <tr>
                        <th class="pos-target-no-head">{% lang pos_no = 'STT' %}</th>
                        <th class="pos-target-product">{% lang pos_target_product = 'Sản phẩm' %}</th>
                        {% set weekdays = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] %}
                        {% for d in weekdays %}
                        <th style="width: 80px;">{{ d|date('l') }}</th>
                        {% endfor %}
                        <th style="width: 50px;">&nbsp;</th>
                    </tr>
                </thead>
                <tbody>
                    {% set targetRowCount = pos.getId?(pos.targets|length):0 %}
                    {% for target in pos.targets %}
                    <tr>
                        <td class="pos-target-no">{{ loop.index }}</td>
                        <td class="pos-target-product">
                            <select data-closing-callback="initProductName" data-id="{{ target.getId }}" data-product-id="{{ target.getProductId }}" style="width: 100%;" class="pos-product-autosave pos-select-product">
                                <option value="{{ target.getProductId }}" selected>{{ target.getProductTitle }}</option>
                            </select>
                        </td>
                        <td><input type="number" class="pos-target-autosave form-control" min="0" data-target-id="{{ target.getId }}" data-id="{{ target.weekdaysTarget.getId }}" data-day='monday' value="{{ target.weekdaysTarget.getMonday }}" /></td>
                        <td><input type="number" class="pos-target-autosave form-control" min="0" data-target-id="{{ target.getId }}" data-id="{{ target.weekdaysTarget.getId }}" data-day='tuesday' value="{{ target.weekdaysTarget.getTuesday }}" /></td>
                        <td><input type="number" class="pos-target-autosave form-control" min="0" data-target-id="{{ target.getId }}" data-id="{{ target.weekdaysTarget.getId }}" data-day='wednesday' value="{{ target.weekdaysTarget.getWednesday }}" /></td>
                        <td><input type="number" class="pos-target-autosave form-control" min="0" data-target-id="{{ target.getId }}" data-id="{{ target.weekdaysTarget.getId }}" data-day='thursday' value="{{ target.weekdaysTarget.getThursday }}" /></td>
                        <td><input type="number" class="pos-target-autosave form-control" min="0" data-target-id="{{ target.getId }}" data-id="{{ target.weekdaysTarget.getId }}" data-day='friday' value="{{ target.weekdaysTarget.getFriday }}" /></td>
                        <td><input type="number" class="pos-target-autosave form-control" min="0" data-target-id="{{ target.getId }}" data-id="{{ target.weekdaysTarget.getId }}" data-day='saturday' value="{{ target.weekdaysTarget.getSaturday }}" /></td>
                        <td><input type="number" class="pos-target-autosave form-control" min="0" data-target-id="{{ target.getId }}" data-id="{{ target.weekdaysTarget.getId }}" data-day='sunday' value="{{ target.weekdaysTarget.getSunday }}" /></td>
                        <td><button data-id="{{ target.getId }}" title="{% lang pos_btn_delete_target_title = 'Xoá chỉ tiêu cho sản phẩm này' %}" type="button" class="pos-target-btn-delete btn btn-danger"><i class="fa fa-close"></i></button></td>
                    </tr>
                    {% endfor %}
                    <tr>
                        <td class="pos-target-no">{{ targetRowCount+1 }}</td>
                        <td>
                            <select data-closing-callback="initProductName" data-placeholder="{% lang pos_target_choose_product = 'Nhập tên hoặc mã sản phẩm' %}" name="targets[product_ids][]" style="width: 100%;" class="pos-select-product">
                                <option></option>
                            </select>
                        </td>
                        {% for d in weekdays %}
                        <td><input type="number" name="targets[{{ d|date('N') }}][]" class="form-control" min="0" /></td>
                        {% endfor %}
                        <td><button title="{% lang pos_btn_add_target_title = 'Thêm chỉ tiêu sản phẩm cho cửa hàng' %}" type="button" class="pos-target-btn-add btn btn-info"><i class="fa fa-plus"></i></button></td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan=2 align="right">
                            <p class="inline help-block">{% lang product_quick_create_help = 'Không tìm thấy trong danh sách lựa chọn ở trên?' %}</p>
                            <button data-toggle="modal" data-target="#modal-product" data-callback="targetCreateProduct" type="button" class="pos-product-btn-add inline btn btn-info"><i class="fa fa-plus"></i> {% lang product_btn_quick_create = 'Thêm sản phẩm mới' %}</button>
                        </td>
                        <td colspan=8>&nbsp;</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
