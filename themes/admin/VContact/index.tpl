
{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block header %}{{ LANG.t('vcontact_header',"Quản lý thông tin liên hệ") }}{% endblock %}
{% block body %}
<div class="col-md-4">
    <!-- Default box -->
    <div class="box">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not edit %}{{ LANG.t('vcontact_create_title',"Tạo Thông Tin Mới") }}
                {% else %}{{ LANG.t('vcontact_edit_title',"Chỉnh Sửa Thông Tin:") }} <b>{{ data.getFirstname }}</b>{% endif %}
            </h3>
        </div>
        <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}{% if not edit %}index{%else%}edit{% endif %}" method="post">
            <div class="box-body">
                <div class="form-group">
                    <label for="vcontacts_firstname">{{ LANG.t('vcontact_firstname','Tên') }}</label>
                    <input type="text" class="form-control" name="vcontacts_firstname" value="{{ data.getFirstname }}" />
                </div>
                <div class="form-group">
                    <label for="vcontacts_lastname">{{ LANG.t('vcontact_lastname','Họ') }}</label>
                    <input type="text" class="form-control" name="vcontacts_lastname" value="{{ data.getLastname }}" />
                </div>
                <div class="form-group">
                    <label for="vcontacts_gender">{{ LANG.t('vcontact_gender','Giới tính') }}</label>&nbsp;
                    <input type="radio" class="minimal" name="vcontacts_gender"{% if not edit %} checked{% endif %} /> Nam&nbsp;
                    <input type="radio" class="minimal" name="vcontacts_gender" /> Nữ
                </div>
                <div class="form-group">
                    <label for="vcontacts_birthday">{{ LANG.t('vcontact_birthday','Ngày sinh') }} <small class="label bg-red">{{ LANG.t('admin_required', 'Bắt buộc') }}</small></label>
                    <input type="text" class="form-control" name="vcontacts_birthday" value="{{ data.getFirstName }}" required>
                </div>
                <div class="form-group">
                    <label for="vcontacts_personal_id">{{ LANG.t('vcontact_personal_id','CMND') }}</label>
                    <input type="text" class="form-control" name="vcontacts_personal_id" value="{{ data.getLastName }}">
                </div>
                {% if languages %}
                <div class="form-group">
                    <label for="admin_languages_id">{{ LANG.t('admin_language',"Ngôn ngữ sử dụng") }}</label>
                    <select class="form-control" name="admin_languages_id">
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
</div>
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
                    <th>{{ LANG.t('admin_status',"Trạng thái") }}</th>
                    <th style="width: 40px">{{ LANG.t('admin_edit',"Sửa") }}</th>
                    <th style="width: 40px">{{ LANG.t('admin_delete',"Xoá") }}</th>
                </tr>
                {% for row in list %}
                <tr>
                    <td>{{ row.getId }}</td>
                    <td>{{ row.getEmail }}</td>
                    <td>{% if row.getStatus %}<span class="label label-success">{{ LANG.t('admin_status_active',"Hoạt động") }}</span>
                        {% else %}<span class="label label-danger">{{ LANG.t('admin_status_disable',"Không hoạt động") }}{% endif %}</span>
                    </td>
                    <td><a href="{{ MODULE_URL }}edit/{{ row.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                    <td><a href="javascript:confirmDelete('{{ LANG.t('admin_confirm_delete',"Bạn có thật sự muốn xóa?") }}', '{{ MODULE_URL }}delete/{{ row.getId }}')"><i class="text-red fa fa-2x fa-close">&nbsp;</i></a></td>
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
