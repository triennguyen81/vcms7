{% extends 'layout.tpl' %}
{% block header %}{% lang pos_setup_role = 'Thiết lập vai trò người dùng' %}{% endblock %}
{% block body %}<!-- Default box -->
<form id="frm-pos" name="frm" role="form" action="{{ MODULE_URL }}save/{{ pos.getId }}" method="post">
    <div class="col-lg-6">
        <div class="box box-info">
            <div class="box-header with-border">
                <i class="fa fa-info-circle text-light-blue"></i>
                <h3 class="box-title">
                    {% lang pos_role_user = 'Người dùng' %}: <b>{{ user.getFirstName }} {{ user.getLastName }}</b>
                </h3>
                <div id="sticker" class="pull-right">
                    <div class="pull-right btn-group">
                        <a href="{{ BASE_URL }}admin/list" class="btn btn-default"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</a>
                        <a href="{{ BASE_URL }}admin/list" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</a>
                    </div>
                </div>
            </div>
            <div class="box-body">
                <div class="input-group">
                    <div class="input-group-addon">
                        {% lang pos_role_select_user = 'Chọn người dùng' %}:
                    </div>
                    <select id='pos-role-select-user' class="form-control vs-select" style="width: 250px">
                        <option value="{{ user.getId }}">{{ user.getFirstName }} {{ user.getLastName }}</option>
                    </select>
                </div>
                {% include 'Pos/Role/form.poss.tpl' %}
            </div>
            <div class="box-footer">
                <div class="pull-right btn-group">
                    <a href="{{ BASE_URL }}admin/list" class="btn btn-default"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</a>
                    <a href="{{ BASE_URL }}admin/list" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</a>
                </div>
            </div>
        </div><!-- /.box -->
    </div>
</form>
{% endblock %}
{% block custom_js %}
{% include 'Pos/Role/form.js.tpl' %}
{% include 'Admin/form.modal.tpl' %}
{% include 'Admin/form.modal.js.tpl' %}
{% endblock %}
