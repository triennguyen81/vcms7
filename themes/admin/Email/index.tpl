{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t(REQUEST.vs(0) ~ '_index_header',"Quản lý Email nhận tin") }}{% endblock %}

{% block custom_css %}
<style type="text/css">
#list-selected {
    padding: 10px
}
#list-selected .label,.email-groups .label {
    padding: 0 5px 10px 5px;
    margin-bottom: 5px;
    display: inline-block
}
#list-selected .close,.email-groups .close {
    float: none;
    margin-left: 5px;
    position: relative;
    top: 3px
}
</style>
{% endblock custom_css %}

{% block body %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header">
            <form action="{{ MODULE_URL }}search" method="post">
                <div class="col-md-2">
                    <input name="keyword" type="text" class="form-control" placeholder="{% lang noedit email_search_title_placeholder = 'Nhập vào từ khóa tìm kiếm' %}" value="{{ REQUEST.get('keyword') }}" />
                </div>
                <div class="col-md-10">
                    <button type="submit" class="btn btn-primary btn-search">{% lang email_search_button = 'Tìm kiếm' %}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="col-md-12">
    <form action="{{ MODULE_URL }}MultiUpdate" method="post" id="form_multi_update_emails">
    <div class="box box-info">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang email_list = 'Danh sách email nhận tin' %}</h3>

            <div class="pull-right">
                {% if SETTING.s('email_send_tool', 0) %}
                    <a href="{{ MODULE_URL }}createTask" class="btn btn-primary" title="{% lang email_task_create_btn = 'Tạo tác vụ' %}"><i class="fa fa-send"></i> {% lang email_task_create_btn = 'Tạo tác vụ' %}</a>
                    <a href="{{ MODULE_URL }}send" class="btn btn-primary" title="{% lang email_quick_send_btn = 'Gửi nhanh' %}"><i class="fa fa-send"></i> {% lang email_quick_send_btn = 'Gửi nhanh' %}</a>
                {% endif %}
                {% if groups is not empty %}
                    <div class="btn-group">
                        <button type="button" class="btn btn-warning dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-object-group"></i> {% lang email_group_button_add = 'Thiết lập nhóm' %} <span class="caret"></span></button>
                        <ul class="dropdown-menu">
                        {% for group in groups %}
                            <li><a href="{{ MODULE_URL }}setGroup/{{ group.getId }}" title="{{ group.getTitle }}">{{ group.getTitle }}</a></li>
                        {% endfor %}
                        </ul>
                    </div>
                {% endif %}
                {% if SETTING.s('email_import_excel') %}
                <a class="btn btn-info" title="{% lang email_import_excel = 'Nhập email qua file Excel' %}" data-toggle="modal" data-target="#modal-import" href="#"><i class="fa fa-upload"></i></a>
                {% endif %}
                <a href="{{ MODULE_URL }}export" class="btn btn-info" title="{% lang email_export = 'Xuất danh sách ra file excel' %}">
                    <i class="fa fa-download"></i>
                </a>
            </div>
        </div>
        <div class="box-body table-responsive no-padding">
            <div id="list-selected">{% include 'Email/list.selected.tpl' %}</div>
            <table id="list-emails" class="table table-responsive table-hover table-striped">
                <tr>
                    <th style="width: 20px">
                        <input id="chkAllEmails" name="chkAll" class="minimal" type="checkbox">
                    </th>
                    <th>{% lang email_name = 'Tên khách hàng' %}</th>
                    <th>{% lang global_email = 'Email' %}</th>
                    {% if SETTING.s('email_show_group', 0) %}
                        <th>{% lang email_group_th = 'Nhóm' %}</th>
                    {% endif %}
                    <th>{% lang email_phone = 'Điện thoại' %}</th>
                    <th>{% lang email_register_date = 'Ngày đăng ký' %}</th>
                    <th>{% lang global_status = 'Trạng thái' %}</th>
                    <th style="width: 40px">{% lang global_delete = 'Xoá' %}</th>
                </tr>
                {% for row in items %}
                    <tr>
                        <td>
                            <input name="chkId[]" class="minimal chkEmail" type="checkbox" value="{{ row.getId }}">
                        </td>
                        <td>
                            <a data-name="name" class="editable-text" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getName }}" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);">
                                {{ row.getName }}
                            </a>
                        </td>
                        <td>{{ row.getEmail }}</td>
                        {% if SETTING.s('email_show_group', 0) %}
                            <td class="email-groups">
                            {% for g in row.getGroups %}
                                <span class="label label-info">{{ g.getTitle }}<button type="button" class="close" aria-hidden="true" data-id="{{ g.getId }}" data-email-id="{{ row.getId }}">×</button></span>&nbsp;
                            {% endfor %}
                            </td>
                        {% endif %}
                        <td>
                            <a data-name="phone" class="editable-text" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getPhone }}" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);">
                                {{ row.getPhone }}
                            </a>
                        </td>
                        <td>{{ row.getCreatedAt|date(SETTING.s('datetime_date_input_format', 'd/m/Y')) }}</td>
                        <td id="td-{{ row.getId }}">
                            <a class="vs-status" data-id="{{ row.getId }}" data-status={{ row.getStatus?'true':'false' }} href="#" title="{% if row.getStatus %}{% lang global_btn_status_enable = 'Trạng thái đang được bật, bấm vào đây để TẮT' %}{% else %}{% lang global_btn_status_disable = 'Trạng thái đang được tắt, bấm vào đây để BẬT' %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ row.getStatus?'on':'off' }}"></i></a>
                        </td>
                        <td>
                            <a title="{% lang noedit email_btn_delete_hint = 'Xoá email này' %}" data-url="{{ MODULE_URL }}delete/{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a>
                        </td>
                    </tr>
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}">
                <i class="fa fa-remove"></i> {% lang global_delete = 'Xóa' %}
            </button>
            {% include 'partials/paging.tpl' %}
        </div><!-- .box-footer -->
    </div><!-- .box -->
    </form>
</div>

{% include 'Email/import.form.tpl' %}
{% endblock %}

{% block custom_js %}
{% include 'partials/modal.confirm.tpl' %}
{% include 'partials/editable.tpl' %}
<script>
$vsAdmin.initCheckAll('#form_multi_update_emails', '#chkAllEmails', '.chkEmail');

$('.chkEmail').on('ifChecked',function(event){
    $vsAdmin.post('{{ MODULE_URL }}select', {
        data: {
            id: $(this).val()
        },
        success: function($response) {
            $('#list-selected').html($response.data);
        },
        fail: function($response) {
            $vsAdmin.showError($response.message);
        }
    });
});

$(document).on('click', '#list-selected .close', function() {
    $vsAdmin.post('{{ MODULE_URL }}unselect', {
        data: {
            id: $(this).data('id')
        },
        success: function($response) {
            $('#list-selected').html($response.data);
        },
        fail: function($response) {
            $vsAdmin.showError($response.message);
        }
    });
});

$(document).on('click', '.email-groups .close', function() {
    $vsAdmin.blockPage();

    var obj = $(this);

    $vsAdmin.post('{{ MODULE_URL }}removeEmailGroup', {
        data: {
            id: obj.data('id'),
            email_id: obj.data('email-id')
        },
        success: function($response) {
            obj.parent().remove();
            $vsAdmin.unblockPage();
        },
        fail: function($response) {
            $vsAdmin.showError($response.message);
            $vsAdmin.unblockPage();
        }
    });

    $vsAdmin.unblockPage();
});

$(document).ready(function(){

});
</script>
{% endblock custom_js %}
