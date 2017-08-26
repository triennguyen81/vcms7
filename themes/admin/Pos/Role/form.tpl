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
                {% include 'partials/ajax.messagebox.tpl' %}
                <table class="table table-responsive table-hover table-striped" style="max-width: 1000px;">
                    <thead>
                        <tr>
                            <th style="width: 30px" rowspan="2">{% lang global_number = "STT" %}
                            <th>{% lang pos_title = 'Tên cửa hàng' %}</th>
                            <th style="width: 200px">{% lang pos_role = 'Vai trò' %}</th>
                            <th style="width: 80px">{% lang pos_reset = 'Huỷ vai trò' %}</th>
                        </tr>
                    </thead>
                    <tbody>
                        {% for pos in poss %}
                        <tr>
                            <td>{{ loop.index }}</td>
                            <td>{{ pos.getTitle }}</td>
                            <td><select data-id="{{ pos.getId }}" style="width: 100%;" class="pos-role-autosave vs-select form-control">
                                <option value="">{% lang pos_roles_choose_role = 'Chọn vai trò' %}</option>
                                {% for group in groups %}
                                <option value="{{ group.getId }}"{{ pos.userHasRole(user,group)?' selected':'' }}>{{ group.getTitle }}</option>
                                {% endfor %}
                            </select></td>
                            <td><button data-id="{{ pos.getId }}" type="button" class="btn-reset-role btn btn-default"><i class="fa fa-reply"></i></button></td>
                        </tr>
                        {% endfor %}
                    </tbody>
                </table>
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
