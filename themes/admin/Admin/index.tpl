{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock %}
{% block header %}{{ LANG.get('admin_header',"Quản lý Admin") }}{% endblock %}
{% block body %}
<div class="col-md-6">
    <!-- Default box -->
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">{{ LANG.get('admin_create_new','Thêm mới') }}</h3>
        </div>
        <form role="form" action="{{ MODULE_URL }}{% if not edit %}index{%else%}edit{% endif %}" method="post">
            <div class="box-body">
                <div class="form-group">
                    <label for="admin_email">{{ LANG.get('admin_email','Email') }}</label>
                    <input type="email" class="form-control" id="admin_email" name="admin_email" placeholder="" value="{{ data.admin_email }}">
                </div>
                <div class="form-group">
                    <label for="admin_password">{{ LANG.get('admin_password','Mật khẩu') }}</label>
                    <input type="password" class="form-control" id="admin_password" name="admin_password" placeholder="">
                </div>
            </div>
            <!-- /.box-body -->
            <div class="box-footer">
                <button type="submit" class="btn btn-primary">{{ LANG.get('admin_save','Lưu') }}</button>
            </div>
            <!-- /.box-footer-->
        </form>
    </div>
    <!-- /.box -->
</div>
<div class="col-md-6">
    <div class="box">
        <div class="box-header">
            <h3 class="box-title">{{ LANG.get('admin_list',"Danh sách") }}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <table class="table table-hover table-striped">
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th style="width: 40px">{{ LANG.get('admin_edit',"Sửa") }}</th>
                    <th style="width: 40px">{{ LANG.get('admin_delete',"Xoá") }}</th>
                </tr>
                {% for row in list %}
                <tr>
                    <td>{{ row.getId() }}</td>
                    <td>{{ row.getEmail() }}</td>
                    <td><a href="{{ MODULE_URL }}edit/{{ row.getId() }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                    <td><a href="{{ MODULE_URL }}delete/{{ row.getId() }}"><i class="text-red fa fa-2x fa-close">&nbsp;</i></a></td>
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
{% endblock %}