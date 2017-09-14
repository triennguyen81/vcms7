{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('user_index_header', "Quản lý thành viên") }} {% endblock %}
{% block body %}
{% include 'User/filter.tpl' %}
<div class="col-md-12">
    <form id="form_multi_update_users" action="{{ MODULE_URL }}MultiUpdate" method="post">
        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">{{ LANG.t('user_title',"Danh sách thành viên") }}</h3>
                <div class="box-tools pull-right">
                    {% if SETTING.s('user_allow_excel_export', 0) == 1 %}
                    <a class="btn btn-info" href="{{ MODULE_URL }}export&{{ exportVars }}">
                        <i class="fa fa-download"></i>
                    </a>
                    {% endif %}
                    <a class="btn btn-info" href="{{ MODULE_URL }}add" title="{% lang user_add = 'Thêm mới' %}">
                        <i class="fa fa-plus" aria-hidden="true"></i>
                    </a>
                </div>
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
                            <th>#</th>
                            <th>{{ LANG.t('user_lastname',"Họ") }}</th>
                            <th>{{ LANG.t('user_firstname',"Tên") }}</th>
                            <th>{{ LANG.t('user_email',"Email") }}</th>
                            <th>{{ LANG.t('user_phone',"Số điện thoại") }}</th>
                            <th>{{ LANG.t('user_birthday',"Sinh nhật") }}</th>
                            <th>{{ LANG.t('user_gender',"Giới tính") }}</th>
                            <th>{{ LANG.t('user_register_date',"Ngày đăng ký") }}</th>
                            <th style="width: 80px">{{ LANG.t('global_status',"Trạng thái") }}</th>
                            <th style="width: 50px">{% lang global_btn_edit = "Sủa" %}</th>
                            <th style="width: 50px">{{ LANG.t('global_delete',"Xóa") }}</th>
                        </tr>
                        {% for item in items%}
                        <tr>
                            <td>
                                <input name="chkId[]" class="minimal chkUser" type="checkbox" value="{{ item.getId }}">
                            </td>
                            <td>{{ item.getId }}</td>
                            <td>
                                <a data-name="last_name" class="editable-text" data-type="text" data-pk="{{ item.getId }}" data-value="{{ item.getLastName }}" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);">
                                    {{ item.getLastName }}
                                </a>
                            </td>
                            <td>
                                <a data-name="first_name" class="editable-text" data-type="text" data-pk="{{ item.getId }}" data-value="{{ item.getFirstName }}" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);">
                                    {{ item.getFirstName }}
                                </a>
                            </td>
                            <td>{{ item.getEmail }}</td>
                            <td>
                                <a data-name="phone" class="editable-text" data-type="text" data-pk="{{ item.getId }}" data-value="{{ item.getPhone }}" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);">
                                    {{ item.getPhone }}
                                </a>
                            </td>
                            <td>{{ item.getBirthdayDate }}</td>
                            <td>{{ item.getGenderText }}</td>
                            <td>{{ item.getRegisterDate }}</td>
                            <td id="td-{{ item.getId }}">
                                <hasperm>
                                {% if item.getStatus %}
                                <a href="javascript:setStatus({{ item.getId }},'disable')" title="{% lang noedit global_btn_active = 'Trạng thái đang bật, bấm vào đây để TẮT' %}"><i class="fa fa-2x fa-toggle-on"></i></a>
                                {% else %}
                                <a href="javascript:setStatus({{ item.getId }},'enable')" title="{% lang noedit global_btn_disable = 'Trạng thái đang tắt, bấm vào đây để BẬT' %}"><i class="fa fa-2x fa-toggle-off"></i></a>
                                {% endif %}
                                </hasperm>
                            </td>
                            <td>
                                <hasperm>
                                <a href="{{ MODULE_URL }}edit/{{ item.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a>
                                </hasperm>
                            </td>
                            <td>
                                <hasperm>
                                    <a data-objact="delete" data-objname="{{ item.getTitle }}" data-objid="{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a>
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
{% include 'partials/daterange.picker.tpl' %}
{% endblock custom_js %}
