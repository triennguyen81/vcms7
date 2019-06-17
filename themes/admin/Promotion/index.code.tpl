<div class="box">
    <div class="box-header">
        <i class="fa fa-bars text-light-blue"></i>
        <h3 class="box-title">{% lang promotion_list_code = 'Danh sách mã khuyến mãi' %}</h3>
    </div>
    <!-- /.box-header -->
    <div class="box-body">
        <form id="form_multi_update_coupon_code" action="{{ MODULE_URL }}MultiUpdateCouponCode/{{ promotion. getId }}" method="post">
        <table id="couponCodeTable" class="table dataTable table-responsive table-hover table-striped">
            <thead>
                <tr>
                    <th style="padding-left: 10px">
                        <input name="chkAll" id="chkAllCodes" class="minimal" type="checkbox">
                        <button name="action_multi_delete" type="submit" class="btn btn-xs btn-danger" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}" value="1"><i class="fa fa-trash"></i></button>
                    </th>
                    <th>
                        {% lang promotion_coupon_code = 'Mã khuyến mãi' %}
                    </th>
                    <th>
                        {% lang promotion_coupon_code_created = 'Ngày tạo mã' %}
                    </th>
                    <th>{% lang promotion_coupon_code_public_limit = 'Số lượng sử dụng tối đa' %}</th>
                    {% if collaborators is not empty %}
                    <th>
                        {% lang promotion_coupon_code_partner = 'Cộng tác viên' %}
                    </th>
                    {% endif %}
                    <th>
                        {% lang promotion_coupon_code_total_orders = 'Tổng giá trị các đơn hàng' %}
                    </th>
                    {#<th style="width: 40px">{% lang promotion_edit = 'Sửa' %}</th>#}
                    <th style="width: 40px">{% lang promotion_delete = 'Xoá' %}</th>
                </tr>
            </thead>
            {% for key, row in couponCodes %}
                <tr>
                    <td>
                        <input name="chkId[]" class="minimal chkCode" type="checkbox" value="{{ row.getId }}">
                    </td>
                    <td>
                        {#<a href="#" data-toggle="lightbox" data-remote="{{ MODULE_URL }}editCouponCode/{{ row.getId }}" data-title="{% lang noedit promotion_coupon_code_edit_title = 'Sửa mã khuyến mãi' %}" title="{% lang noedit promotion_coupon_code_edit_code = 'Bấm vào đây để chỉnh sửa mã khuyến mãi này' %}">#}
                        <a title="{% lang noedit promotion_quick_edit_coupon_code = 'Bấm vào đây để chỉnh sửa mã' %}"
                            data-name="title" class="editable-text" data-type="text" data-pk="{{ row.getId }}"
                            data-value="{{ row.getCode }}" data-url="{{ MODULE_URL }}updateCouponMultiCode" href="javascript:void(0);">{{ row.getCode }}</a>
                    </td>
                    <td>{{ row.getCreatedAt | date('d/m/Y H:i:s') }}</td>
                    <td>
                        <a title="{% lang noedit promotion_quick_edit_coupon_code_limit = 'Bấm vào đây để chỉnh sửa số lượng sử dụng tối đa' %}"
                            data-name="limit" class="editable-text" data-type="text" data-pk="{{ row.getId }}"
                            data-value="{{ row.getLimit }}" data-url="{{ MODULE_URL }}updateCouponCodeLimit" href="javascript:void(0);">{{ row.getLimit ? row.getLimit : LANG.t('promotion_MULTI_CODE_no_limit', 'Không giới hạn') }}</a>
                    </td>

                    {% if collaborators is not empty %}
                    <td>
                        <select name="collaborators" class="select_collaborator" data-id="{{ row.getId }}">
                            <option value="">{% lang promotion_coupon_code_select_collaborator = '-- Chọn Cộng Tác Viên --' %}</option>
                        {# for key, co in collaborators %}
                            <option value="{{ co.getId }}"{{ row.getObjects['Collaborator'][0] == co.getId ? ' selected=""' }}>{{ co.getName }}</option>
                        {% endfor #}
                        </select>
                        <span id="collaborator_{{ row.getId }}" class="label label-primary">{{ collaborators[row.getObjects['Collaborator'][0]].getName }}</span>
                    </td>
                    {% endif %}
                    <td>{{ row.getOrdersTotal|number_format }} đ</td>
                    {#<td>
                        <a title="{% lang promotion_coupon_code_btn_edit = 'Sửa thông tin mã khuyến mãi này' %}" href="{{ MODULE_URL }}editCouponCode/{{ row.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a>
                    </td>#}
                    <td>
                        <a title="{% lang promotion_btn_delete_hint = 'Xoá bài này' %}" data-objurl="{{ MODULE_URL }}deleteCouponCode/{{ row.getId }}" data-objname="{{ row.getCode }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a>
                    </td>
                </tr>
            {% endfor %}
        </table>
        </form>
    </div><!-- .box-body -->
</div><!-- .box -->