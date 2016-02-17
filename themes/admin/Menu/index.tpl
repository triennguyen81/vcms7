{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block header %}{{ LANG.t('menu_header',"Quản lý Menu") }}{% endblock %}
{% block body %}
<div class="col-md-6">
    <!-- Default box -->
    <div class="box">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not edit %}{{ LANG.t('menu_create_title',"Tạo Menu mới") }}
                {% else %}{{ LANG.t('menu_edit_title',"Chỉnh sửa Menu: ") }} <b>{{ data.menus_title }}</b>{% endif %}
            </h3>
        </div>
        <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}{% if not edit %}index{%else%}edit{% endif %}" method="post">
            <div class="box-body">
                <div class="form-group">
                <label for="menus_title">{{ LANG.t('menu_title','Tiêu đề') }} <small class="label bg-red">{{ LANG.t('menu_required', 'Bắt buộc') }}</small></label>
                    <input type="text" class="form-control" id="menus_title" name="menus_title" placeholder="" value="{{ data.menus_title }}" required>
                </div>
                <div class="row">
                    <div class="col-xs-4"><label>{{ LANG.t('menu_status','Trạng thái') }}</label>
                        <div class="checkbox">
                            <input type="hidden" name="menus_status" value="0">
                            <input type="checkbox" id="menus_status" name="menus_status" class="minimal" value="1" {% if not data or data.menus_status %} checked {% endif %}> {{ LANG.t('menu_active',"Kích hoạt") }}
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.box-body -->
            {% if data.menus_id %}<input type="hidden" id="menus_id" name="menus_id" value="{{ data.menus_id }}" />{% endif %}
            <div class="box-footer">
                <button type="submit" class="btn btn-primary">{{ LANG.t('menu_save','Lưu') }}</button>
                <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL }}'">{{ LANG.t('menu_cancel',"Bỏ qua") }}</button>
            </div>
            <!-- /.box-footer-->
        </form>
    </div>
    <!-- /.box -->
</div>
<div class="col-md-6">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{{ LANG.t('menu_list',"Danh sách") }}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <table class="table table-hover table-striped">
                <tr>
                    <th>ID</th>
                    <th>{{ LANG.t('menu_title',"Tiêu đề") }}</th>
                    <th>{{ LANG.t('menu_status',"Trạng thái") }}</th>
                    <th style="width: 40px">{{ LANG.t('menu_edit',"Sửa") }}</th>
                    <th style="width: 40px">{{ LANG.t('menu_delete',"Xoá") }}</th>
                </tr>
                {% for row in list %}
                <tr>
                    <td>{{ row.getId }}</td>
                    <td>{{ row.getTitle }}</td>
                    <td>{% if row.getStatus %}<span class="label label-success">{{ LANG.t('menu_status_active',"Hoạt động") }}</span>
                        {% else %}<span class="label label-danger">{{ LANG.t('menu_status_disable',"Không hoạt động") }}{% endif %}</span>
                    </td>
                    <td><a href="{{ MODULE_URL }}edit/{{ row.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                    <td><a href="javascript:confirmDelete('{{ LANG.t('menu_confirm_delete',"Bạn có thật sự muốn xóa?") }}', '{{ MODULE_URL }}delete/{{ row.getId }}')"><i class="text-red fa fa-2x fa-close">&nbsp;</i></a></td>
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
        $("#frm").sisyphus();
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