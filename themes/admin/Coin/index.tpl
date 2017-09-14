{% extends 'layout.tpl' %}
{% block header %}{% lang user_index_header = "Quản lý tài khoản điểm tín dụng" %} {% endblock %}
{% block body %}
<div class="col-md-12">
    <form id="form_multi_update_users" action="{{ MODULE_URL }}MultiUpdate" method="post">
        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">{% lang user_title = "Danh sách tài khoản" %}</h3>
            </div>
            <div class="box-body">
                <div class="table-responsive">
                    <div class="col-md-2">
                        <div id="sticker">
                            <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = "Xóa hết các mục đã chọn" %}">
                                <i class="fa fa-remove"></i> {% lang global_delete = "Xóa" %}
                            </button>
                        </div>
                    </div>
                    <table class="table">
                        <tr>
                            <th><input id="chkAllUsers" class="minimal" type="checkbox"></th>
                            <th><a title="{% lang global_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}&sort=id{{ REQUEST.get('order') == '' ? '&order=desc' }}">#</a></th>
                            <th>{% lang user_name = "Họ tên" %}</th>
                            <th>{% lang user_email = "Email" %}</th>
                            <th>{% lang user_phone = "Số điện thoại" %}</th>
                            <th><a title="{% lang global_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}&sort=amount{{ REQUEST.get('order') == '' ? '&order=desc' }}">{% lang coin_amount = "Điểm tín dụng" %}</a></th>
                            <th><a title="{% lang global_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}&sort=created_at{{ REQUEST.get('order') == '' ? '&order=desc' }}">{% lang coin_created_date = "Ngày khởi tạo" %}</a></th>
                            <th style="width: 80px">{% lang global_status = "Trạng thái" %}</th>
                            <th style="width: 50px">{% lang global_delete = "Xóa" %}</th>
                        </tr>
                        {% for account in coinAccounts %}
                        <tr>
                            <td>
                                <input name="chkId[]" class="minimal chkUser" type="checkbox" value="{{ account.getId }}">
                            </td>
                            <td>{{ account.getId }}</td>
                            <td>{{ account.firstParent.getName }}</td>
                            <td>{{ account.firstParent.getEmail }}</td>
                            <td>{{ account.firstParent.getPhone }}</td>
                            <td title="{% lang coin_edit_amount_title = "Bấm vào điểm để sửa" %}"><a data-max='2000000000' data-title="{% lang coin_max_amount = "Số điểm tối đa" %}: 2,000,000,000" data-name="amount" class="editable-text" data-parse="integer" data-type="number" data-pk="{{ account.getId }}" data-value="{{ account.getAmount }}" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);">
                                {{ account.getAmount }}</a></td>
                            <td>{{ account.getCreatedAt|date('d/m/Y H:i:s') }}</td>
                            <td id="td-{{ account.getId }}">
                                <hasperm>
                                {% if account.getStatus %}
                                <a href="javascript:setStatus({{ account.getId }},'disable')" title="{% lang noedit global_btn_active = 'Trạng thái đang bật, bấm vào đây để TẮT' %}"><i class="fa fa-2x fa-toggle-on"></i></a>
                                {% else %}
                                <a href="javascript:setStatus({{ account.getId }},'enable')" title="{% lang noedit global_btn_disable = 'Trạng thái đang tắt, bấm vào đây để BẬT' %}"><i class="fa fa-2x fa-toggle-off"></i></a>
                                {% endif %}
                                </hasperm>
                            </td>
                            <td>
                                <hasperm>
                                    <a data-objact="delete" data-objname="{{ account.getTitle }}" data-objid="{{ account.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a>
                                </hasperm>
                            </td>
                        </tr>
                        {% endfor %}
                    </table>
                </div><!-- .table-responsive -->
            </div><!-- .box-body -->
            <div class="box-footer">
                {% include 'partials/paging.tpl' %}
            </div><!-- .box-footer -->
        </div>
    </form>
</div>

{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/editable.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript">
$vsAdmin.initCheckAll('#form_multi_update_users', '#chkAllUsers', '.chkUser');

jQuery(function ($) {
    $(document).ready(function() {
        $("#sticker").sticky({topSpacing: 60, zIndex: 999});
    });
});
</script>
{% endblock custom_js %}
