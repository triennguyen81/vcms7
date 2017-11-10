<div class="box box-info">
    <div class="box-header width-border">
        <i class="fa fa-bars text-light-blue"></i>
        <h3 class="box-title">{% lang credential_list = "Danh sách thông tin đăng nhập" %}</h3>
        <div class="col-md-6 box-tools pull-right">
            <form method="post" action="{{ MODULE_URL }}search">
                <div class="input-group row">
                    <input name="keyword" class="form-control" placeholder="{% lang noedit credential_search_placeholder = "Nhập vào từ khoá cần tìm" %}" value="{{ searchKeyword }}" />
                    <span class="input-group-btn">
                        <button class="btn btn-default"><i class="fa fa-search"></i></button>
                    </span>
                </div>
            </form>
        </div>
    </div>
    <form id="form_multi_update_tags" action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box-body table-responsive">
        <table class="table table-responsive table-hover table-striped">
            <thead>
                <tr>
                    <th style="width: 20px"><input id="chkAllCres" class="minimal" type="checkbox"></th>
                    <th>{% lang credential_name = 'Tên' %}</th>
                    <th>{% lang credential_username = 'Tài khoản' %}</th>
                    <th style="width: 40px">{% lang credential_copy = 'Copy' %}</th>
                    <th style="width: 40px">{% lang global_edit = 'Sửa' %}</th>
                    <th style="width: 40px">{% lang global_delete = 'Xoá' %}</th>
                </tr>
            </thead>
            <tbody>
            {% for item in credentials %}
                <tr>
                    <td>
                        <input name="chkId[]" class="minimal chkCre" type="checkbox" value="{{ item.getId }}">
                    </td>
                    <td>
                        <b><a data-name="name" data-value="{{ item.getName }}" data-url="{{ MODULE_URL }}updateField" data-type="text" data-pk="{{ item.getId }}" class="editable-text" title="{% lang credential_description %}: {{ item.getDescription }}" href="#">{{ item.getName }}</a></b>
                        <p><a href="{{ item.getLocation }}">{{ item.getLocation }}</a></p>
                    </td>
                    <td>
                        <a data-name="username" data-value="{{ item.getUsername }}" data-url="{{ MODULE_URL }}updateField" data-type="text" data-pk="{{ item.getId }}" class="editable-text" href="#">{{ item.getUsername }}</a>
                        <p class="help-block">{{ item.getAlternative }}</p>
                    </td>
                    <td>
                        <button type="button" data-id="{{ item.getId }}" class="btn btn-default btn-copy"><i class="fa fa-copy"></i></button>
<div id="information-{{ item.getId }}" style="display: none">
- Tên: {{ item.getName }}
- Địa chỉ: {{ item.getLocation }}
- Tài khoản: {{ item.getUsername }}
- Mật khẩu: {{ item.decodePassword }}
- Tài khoản phụ: {{ item.getAlternative }}
</div>
                    </td>
                    <td><a href="{{ MODULE_URL }}edit/{{ item.getId }}"><i class="fa fa-2x fa-edit"></i></a></td>
                    <td><a data-url="{{ MODULE_URL }}delete/{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                </tr>
            {% endfor %}
            </tbody>
        </table>
    </div><!-- .box-body -->
    <div class="box-footer">
        <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = "Xóa hết các mục đã chọn" %}"><i class="fa fa-remove"></i> {% lang global_btn_delete = "Xóa" %}</button>
        {% include 'partials/paging.tpl' %}
    </div>
    </form>
</div><!-- .box-info -->
