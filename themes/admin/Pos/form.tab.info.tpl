<div class="row">
    <div class="col-lg-6 col-md-12" style="max-width: 600px;">
        <div class="row">
            <div class="col-lg-6 col-md-6">
                <div class="form-group">
                    <label>{% lang pos_name = 'Tên cửa hàng' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                    <input class="form-control" type="text" name="title" value="{{ pos.getTitle }}">
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <div class="form-group">
                    <label>{% lang pos_phone = 'Điện thoại' %}</label>
                    <input class="form-control" type="text" name="phone" value="{{ pos.getPhone }}">
                </div>
            </div>
            <div class="col-lg-12 col-md-12">
                <div class="form-group">
                    <label>{% lang pos_address = 'Địa chỉ' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                    <input class="form-control" type="text" name="address" value="{{ pos.getAddress }}">
                </div>
            </div>
            <div class="col-lg-8 col-md-8">
                <div class="form-group">
                    <label>{% lang pos_description = 'Mô tả' %}</label>
                    <textarea rows="3" class="form-control" id="description" name="description" placeholder="">{{ pos.getDescription }}</textarea>
                </div>
            </div>
            <div class="col-lg-4 col-md-4">
                <div class="form-group">
                    <label>{% lang global_status = 'Trạng thái' %}</label>
                    <div class="radio">
                        <label class="no-padding">
                            <input type="radio" name="status" value="1"{{ pos.getStatus or pos.getStatus is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = 'Kích hoạt' %}
                        </label>
                    </div>
                    <div class="radio">
                        <label class="no-padding">
                            <input type="radio" name="status" value="0"{{ pos.getStatus is defined and pos.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = 'Vô hiệu hóa' %}
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6 col-md-12" style="max-width: 600px;">
        <label>{% lang pos_roles = 'Phân vai trò' %}</label>
        <p class="help-block">{% lang pos_roles_help = 'Nhập tên, họ, email để tìm tên người dùng. Sau đó chọn vai trò tương ứng cho cửa hàng. Có thể tạm bỏ qua và phân vai trò bằng cách chỉnh sửa sau khi tạo cửa hàng.' %}</p>
        {% if groups is empty %}
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <h4><i class="icon fa fa-warning"></i> {% lang pos_roles_no_group_title = 'Chưa có group nào được tạo!' %}</h4>
            {% lang pos_roles_no_group_text = 'Để phân vai trò người dùng vào cửa hàng, bạn cần phải tạo nhóm người dùng trước. Để tạo nhóm người dùng, bạn có thể <a href=\"%s\" target=_blank><b>bấm vào đây</b></a>.' BASE_URL~'permission/group' %}
        </div>
        {% else %}
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th style="width: 30px;">{% lang global_header_number = 'STT' %}</th>
                        <th class="pos-role-user">{% lang pos_roles_user = 'Người dùng' %}</th>
                        <th class="pos-role-role">{% lang pos_roles_role = 'Vai trò' %}</th>
                        <th style="width: 50px;">&nbsp;</th>
                    </tr>
                </thead>
                <tbody>
                    {% set roleRowCount = pos.getId?pos.users|length:0 %}
                    {% set userIgnoreIds = (pos.users|keys)|join(',') %}
                    {% for user in pos.users %}
                    <tr>
                        <td class="pos-role-no">{{ loop.index }}</td>
                        <td>
                            <select data-group-target="#group-{{ loop.index }}" data-user-id="{{ user.getId }}" data-current-user-id="{{ user.getId }}" data-id="{{ pos.getId }}" style="width: 100%;" class="pos-select-user pos-user-autosave">
                                <option value="{{ user.getId }}" selected>{{ user.getFirstName }} {{ user.getLastName }}</option>
                            </select>
                        </td>
                        <td>
                            <select id="group-{{ loop.index }}" data-id="{{ pos.getId }}" data-user-id="{{ user.getId }}" style="width: 100%;" class="pos-group-autosave pos-select-group vs-select form-control">
                                <option value="">{% lang pos_roles_choose_role = 'Chọn vai trò' %}</option>
                                {% for group in groups %}
                                <option value="{{ group.getId }}"{{ user.belongToGroup(group)?' selected':'' }}>{{ group.getTitle }}</option>
                                {% endfor %}
                            </select>
                        </td>
                        <td><button data-id="{{ pos.getId }}" title="{% lang noedit pos_btn_delete_role_title = 'Xoá vai trò này trong cửa hàng' %}" type="button" class="pos-role-btn-delete btn btn-danger"><i class="fa fa-close"></i></button></td>
                    </tr>
                    {% endfor %}
                    <tr>
                        <td class="pos-role-no">{{ roleRowCount+1 }}</td>
                        <td>
                            <select data-placeholder="{% lang pos_roles_choose_user = 'Nhập tên người dùng' %}" name="roles[user_id][]" style="width: 100%;" class="pos-select-user">
                                <option></option>
                            </select>
                        </td>
                        <td>
                            <select data-placeholder="{% lang pos_roles_choose_role = 'Chọn vai trò' %}" name="roles[group_id][]" style="width: 100%;" class="pos-select-group vs-select form-control">
                                <option></option>
                                {% for group in groups %}
                                <option value="{{ group.getId }}">{{ group.getTitle }}</option>
                                {% endfor %}
                            </select>
                        </td>
                        <td><button title="{% lang noedit pos_btn_add_role_title = 'Thêm người dùng để phân vai trò' %}" type="button" class="pos-role-btn-add btn btn-info"><i class="fa fa-plus"></i></button></td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan=4 align="right">
                            <p class="inline help-block">{% lang admin_quick_create_help = 'Không tìm thấy người dùng trong danh sách lựa chọn ở trên?' %}</p>
                            <button id="pos-btn-create-admin" data-toggle="modal" data-target="#modal-admin" type="button" class="inline btn btn-info"><i class="fa fa-plus"></i> {% lang admin_btn_quick_create = 'Thêm người dùng mới' %}</button>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        {% endif %}
    </div>
</div>
