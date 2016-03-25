{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block header %}{{ LANG.t('admin_header',"Quản lý Admin") }}{% endblock %}
{% block body %}
{% hasperm 'admin/add' 'admin/edit' %}
<div class="col-md-4">
    <hasperm>
    <!-- Default box -->
    <div class="box">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not edit %}{{ LANG.t('admin_create_title',"Tạo Admin mới") }}
                {% else %}{{ LANG.t('admin_edit_title',"Chỉnh sửa Admin: ") }} <b>{{ data.getEmail }}</b>{% endif %}
            </h3>
        </div>
        <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}{% if not edit %}index{%else%}edit{% endif %}" method="post">
            <div class="box-body">
                <div class="form-group">
                    <label for="admin_email">{{ LANG.t('admin_email','Email') }} <small class="label bg-red">{{ LANG.t('admin_required', 'Bắt buộc') }}</small></label>
                    <input type="email" class="form-control" id="admin_email" name="admin_email" placeholder="" value="{{ data.getEmail }}">
                </div>
                <div class="form-group">
                    <label for="admin_password">{{ LANG.t('admin_password','Mật khẩu') }}{% if not edit %} <small class="label bg-red">{{ LANG.t('admin_required', 'Bắt buộc') }}</small>{% endif %}</label>
                    <input type="password" class="form-control" id="admin_password" name="admin_password" placeholder="">
                </div>
                <div class="form-group">
                    <label for="admin_confirm_password">{{ LANG.t('admin_confirm_password','Nhập lại Mật khẩu') }}{% if not edit %} <small class="label bg-red">{{ LANG.t('admin_required', 'Bắt buộc') }}</small>{% endif %}</label>
                    <input type="password" class="form-control" id="admin_confirm_password" name="admin_confirm_password" placeholder="">
                </div>
                <div class="form-group">
                    <label for="admin_first_name">{{ LANG.t('admin_first_name','Tên') }} <small class="label bg-red">{{ LANG.t('admin_required', 'Bắt buộc') }}</small></label>
                    <input type="text" class="form-control" id="admin_first_name" name="admin_first_name" placeholder="" value="{{ data.getFirstName }}" required>
                </div>
                <div class="form-group">
                    <label for="admin_last_name">{{ LANG.t('admin_last_name','Họ') }}</label>
                    <input type="text" class="form-control" id="admin_last_name" name="admin_last_name" placeholder="" value="{{ data.getLastName }}">
                </div>
                {% if languages %}
                <div class="form-group">
                    <label for="admin_languages_id">{{ LANG.t('admin_language',"Ngôn ngữ sử dụng") }}</label>
                    <select class="form-control select2" name="admin_languages_id">
                        {% for language in languages %}
                        <option value="{{ language.getId }}"{% if language.getId == data.getLanguagesId %} selected{% endif %}>{{ language.getNative }}</option>
                        {% endfor %}
                    </select>
                </div>
                {% endif %}
                {% if groups %}
                <div class="form-group">
                    <label for="group_ids[]">{{ LANG.t('admin_group','Nhóm') }}</label>
                    <select class="form-control" name="group_ids[]" multiple="multiple">
                    {% for group in groups %}
                        <option value="{{ group.getId }}"{% if data.isInGroup(group.getId) %} selected{% endif %}>{{ group.getTitle }}</option>
                    {% endfor %}
                    </select>
                </div>
                {% endif %}
                {% if roles %}
                <div class="form-group">
                    <label for="group_ids[]">{{ LANG.t('admin_roles','Nhóm quyền') }}</label>
                    <select class="form-control" name="role_ids[]" multiple="multiple">
                    {% for role in roles %}
                        <option value="{{ role.getId }}"{% if data.hasRole(role.getId) %} selected{% endif %}>{{ role.getTitle }}</option>
                    {% endfor %}
                    </select>
                </div>
                {% endif %}
                <div class="row">
                    <div class="col-xs-4"><label>{{ LANG.t('admin_status','Trạng thái') }}</label>
                        <div class="checkbox">
                            <input type="hidden" name="admin_status" value="0">
                            <input type="checkbox" id="admin_status" name="admin_status" class="minimal" value="1" {% if not data or data.getStatus %} checked {% endif %}> {{ LANG.t('admin_active',"Kích hoạt") }}
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.box-body -->
            {% if data.getId %}<input type="hidden" id="admin_id" name="admin_id" value="{{ data.getId }}" />{% endif %}
            <div class="box-footer">
                <button type="submit" class="btn btn-primary">{{ LANG.t('admin_save','Lưu') }}</button>
                <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL }}'">{{ LANG.t('admin_cancel',"Bỏ qua") }}</button>
            </div>
            <!-- /.box-footer-->
        </form>
    </div>
    <!-- /.box -->
    </hasperm>
</div>
{% endperm %}
<div class="col-md-8">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{{ LANG.t('admin_list',"Danh sách") }}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <table class="table table-hover table-striped">
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    {% hasperm 'admin/edit' %}
                    <th style="width: 80px"><hasperm>{{ LANG.t('admin_status',"Trạng thái") }}</hasperm></th>
                    <th style="width: 40px"><hasperm>{{ LANG.t('admin_edit',"Sửa") }}</hasperm></th>
                    {% endperm %}
                    {% hasperm 'admin/delete' %}
                    <th style="width: 40px"><hasperm>{{ LANG.t('admin_delete',"Xoá") }}</hasperm></th>
                    {% endperm %}
                </tr>
                {% for row in list %}
                <tr>
                    <td>{{ row.getId }}</td>
                    <td>{{ row.getEmail }}</td>
                    {% hasperm 'nolock' 'admin/edit' %}
                    <td id="td-{{ row.getId }}">
                        <hasperm>
                        {% if row.getStatus %}
                        <a href="javascript:setStatus({{ row.getId }},'disable')" title="{{ LANG.t('global_btn_enable',"Đang ở trạng thái kích hoạt, bấm vào đây để vô hiệu hóa") }}"><i class="fa fa-2x fa-toggle-on"></i></a>
                        {% else %}
                        <a href="javascript:setStatus({{ row.getId }},'enable')" title="{{ LANG.t('global_btn_disable',"Đang ở trạng thái vô hiệu hóa, bấm vào đây để kích hoạt") }}"><i class="fa fa-2x fa-toggle-off"></i></a>
                        {% endif %}
                        </hasperm>
                    </td>
                    <td><hasperm><a href="{{ MODULE_URL }}edit/{{ row.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></hasperm></td>
                    {% endperm %}
                    {% hasperm 'nolock' 'admin/delete' %}
                    <td><hasperm><a href="javascript:confirmDelete('{{ LANG.t('admin_confirm_delete',"Bạn có thật sự muốn xóa?") }}', '{{ MODULE_URL }}delete/{{ row.getId }}')"><i class="text-red fa fa-2x fa-close">&nbsp;</i></a></hasperm></td>
                    {% endperm %}
                </tr>
                {% endfor %}
            </table>
        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
    </div>
{% endblock %}
{% block custom_js %}
{% include 'partials/setStatus.tpl' %}
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        //$("#admin_email").inputmask("email");
        $("#frm").validate({
            rules: {
                admin_email: {
                    required: true,
                    email: true
                },
                {% if not edit %}
                admin_password: {
                    required: true,
                    minlength: 6
                },
                admin_confirm_password: {
                    required: true,
                    minlength: 6,
                    equalTo: "#admin_password"
                },
                {% else %}
                admin_password: {
                    minlength: 6
                },
                admin_confirm_password: {
                    minlength: 6,
                    equalTo: "#admin_password"
                },
                {% endif %}
                admin_first_name: {
                    required: true,
                    minlength: 3
                },
            }
        });
    });
});
</script>
{% endblock custom_js %}
