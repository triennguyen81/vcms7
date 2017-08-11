{% extends 'layout.tpl' %}
{% block header %}{% lang store_create_header = 'Tạo cửa hàng mới' %}{% endblock header %}
{% block body %}<!-- Default box -->
<form id="frm-store" name="frm" role="form" action="{{ MODULE_URL }}save/{{ store.getId }}" method="post">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="box box-info">
            <div class="box-header with-border">
                <i class="fa fa-info-circle text-light-blue"></i>
                <h3 class="box-title">
                    {% lang store_info_title = 'Thông tin cửa hàng' %}
                </h3>
                <div id="sticker" class="pull-right">
                    <div class="pull-right btn-group">
                        {% if not store.getId %}
                        <button type="reset" class="btn btn-default"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</button>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_create = 'Tạo mới' %}</button>
                        {% else %}
                        <a href="{{ MODULE_URL }}" class="btn btn-default"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</a>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_edit = 'Chỉnh sửa' %}</button>
                        {% endif %}
                    </div>
                </div>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="col-lg-6 col-md-12">
                        <div class="row">
                            <div class="col-lg-6 col-md-6">
                                <div class="form-group">
                                    <label>{% lang store_name = 'Tên cửa hàng' %} <small class="label bg-red">{% lang global_required= 'Bắt buộc' %}</small></label>
                                    <input class="form-control" type="text" name="name" value="{{ store.getName }}">
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="form-group">
                                    <label>{% lang store_phone = 'Điện thoại' %}</label>
                                    <input class="form-control" type="text" name="phone" value="{{ store.getPhone }}">
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12">
                                <div class="form-group">
                                    <label>{% lang store_address = 'Địa chỉ' %}</label>
                                    <input class="form-control" type="text" name="address" value="{{ store.getAddress }}">
                                </div>
                            </div>
                            <div class="col-lg-8 col-md-8">
                                <div class="form-group">
                                    <label>{% lang store_description = 'Mô tả' %}</label>
                                    <textarea rows="3" class="form-control" id="description" name="description" placeholder="">{{ store.getDescription }}</textarea>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4">
                                <div class="form-group">
                                    <label>{% lang global_status = 'Trạng thái' %}</label>
                                    <div class="radio">
                                        <label class="no-padding">
                                            <input type="radio" name="status" value="1"{{ store.getStatus or store.getStatus is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = 'Kích hoạt' %}
                                        </label>
                                    </div>
                                    <div class="radio">
                                        <label class="no-padding">
                                            <input type="radio" name="status" value="0"{{ store.getStatus is defined and store.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = 'Vô hiệu hóa' %}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12">
                        <label>{% lang store_roles = 'Phân vai trò' %}</label>
                        <p class="help-block">{% lang store_roles_help = 'Nhập tên, họ, email để tìm tên người dùng. Sau đó chọn vai trò tương ứng cho cửa hàng. Có thể tạm bỏ qua và phân vai trò bằng cách chỉnh sửa sau khi tạo cửa hàng.' %}</p>
                        {% if groups is empty %}
                        <div class="alert alert-danger alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                            <h4><i class="icon fa fa-warning"></i> {% lang store_roles_no_group_title = 'Chưa có group nào được tạo!' %}</h4>
                            {% lang store_roles_no_group_text = 'Để phân vai trò người dùng vào cửa hàng, bạn cần phải tạo nhóm người dùng trước. Để tạo nhóm người dùng, bạn có thể <a href=\"%s\" target=_blank><b>bấm vào đây</b></a>.' BASE_URL~'permission/group' %}
                        </div>
                        {% else %}
                        <table class="table table-responsive table-hover table-striped">
                            <thead>
                                <tr>
                                    <th style="width: 30px;">{% lang store_no = "STT" %}</th>
                                    <th>{% lang store_roles_user = 'Người dùng' %}</th>
                                    <th style="width: 150px;">{% lang store_roles_role = 'Vai trò' %}</th>
                                    <th style="width: 50px;">&nbsp;</th>
                                </tr>
                            </thead>
                            <tbody>
                                {% set roleRowCount = store.getId?store.users|length:0 %}
                                {% set userIgnoreIds = (store.users|keys)|join(',') %}
                                {% for user in store.users %}
                                <tr>
                                    <td class="role-no">{{ loop.index }}</td>
                                    <td>
                                        <select data-group-target="#group-{{ loop.index }}" data-user-id="{{ user.getId }}" data-current-user-id="{{ user.getId }}" data-id="{{ store.getId }}" style="width: 100%;" class="select-user user-autosave">
                                            <option value="{{ user.getId }}" selected>{{ user.getFirstName }} {{ user.getLastName }}</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select id="group-{{ loop.index }}" data-id="{{ store.getId }}" data-user-id="{{ user.getId }}" style="width: 100%;" class="group-autosave select-group vs-select form-control">
                                            <option value="">{% lang store_roles_choose_role = 'Chọn vai trò' %}</option>
                                            {% for group in groups %}
                                            <option value="{{ group.getId }}"{{ user.belongToGroup(group)?' selected':'' }}>{{ group.getTitle }}</option>
                                            {% endfor %}
                                        </select>
                                    </td>
                                    <td><button data-id="{{ store.getId }}" title="{% lang store_btn_delete_role_title = 'Xoá vai trò này trong cửa hàng' %}" type="button" class="btn-role-delete btn btn-danger"><i class="fa fa-close"></i></button></td>
                                </tr>
                                {% endfor %}
                                <tr>
                                    <td class="role-no">{{ roleRowCount+1 }}</td>
                                    <td>
                                        <select name="roles[user_id][]" style="width: 100%;" class="select-user">
                                            <option value="" selected>{% lang store_roles_choose_user = 'Nhập tên người dùng' %}</option>
                                        </select>
                                    </td>
                                    <td>
                                        <select name="roles[group_id][]" style="width: 100%;" class="select-group vs-select form-control">
                                            <option value="">{% lang store_roles_choose_role = 'Chọn vai trò' %}</option>
                                            {% for group in groups %}
                                            <option value="{{ group.getId }}">{{ group.getTitle }}</option>
                                            {% endfor %}
                                        </select>
                                    </td>
                                    <td><button title="{% lang store_btn_add_role_title = 'Thêm người dùng để phân vai trò' %}" type="button" class="btn-role-add btn btn-info"><i class="fa fa-plus"></i></button></td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan=4 align="right">
                                        <p class="inline help-block">{% lang admin_quick_create_help = "Không tìm thấy người dùng trong danh sách lựa chọn ở trên?" %}</p>
                                        <button data-toggle="modal" data-target="#modal-admin" type="button" class="inline btn btn-info"><i class="fa fa-plus"></i> {% lang admin_btn_quick_create = "Thêm người dùng mới" %}</button>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                        {% endif %}
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-10 form-group">
                        <label>{% lang store_setup_target = 'Thiết lập chỉ tiêu' %}</label>
                        <p class="help-block">{% lang store_setup_target_help = 'Thiết lập chỉ tiêu bằng cách nhập vào tên sản phẩm và điền vào số lượng muốn thiết lập theo ngày trong tuần.' %}</p>
                        <table class="table table-responsive table-hover table-striped">
                            <thead>
                                <tr>
                                    <th style="width: 30px;">{% lang store_no = "STT" %}
                                    <th>{% lang store_target_product = 'Sản phẩm' %}</th>
                                    {% set weekdays = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] %}
                                    {% for d in weekdays %}
                                    <th style="width: 80px;">{{ d|date('l') }}</th>
                                    {% endfor %}
                                    <th style="width: 50px;">&nbsp;</th>
                                </tr>
                            </thead>
                            <tbody>
                                {% set targetRowCount = store.getId?(store.targets|first).productTargets|length:0 %}
                                {% for target in (store.targets|first).productTargets %}
                                <tr>
                                    <td class="target-no">{{ loop.index }}</td>
                                    <td>
                                        <select data-id="{{ target.getId }}" data-product-id="{{ target.getProductId }}" style="width: 100%;" class="product-autosave select-product">
                                            <option value="{{ target.getProductId }}" selected>{{ target.getProductTitle }}</option>
                                        </select>
                                    </td>
                                    <td><input data-id="{{ target.getId }}" data-day='monday' value="{{ target.getMonday }}" type="number" class="target-autosave form-control" min="0" /></td>
                                    <td><input data-id="{{ target.getId }}" data-day='tuesday' value="{{ target.getTuesday }}" type="number" class="target-autosave form-control" min="0" /></td>
                                    <td><input data-id="{{ target.getId }}" data-day='wednesday' value="{{ target.getWednesday }}" type="number" class="target-autosave form-control" min="0" /></td>
                                    <td><input data-id="{{ target.getId }}" data-day='thursday' value="{{ target.getThursday }}" type="number" class="target-autosave form-control" min="0" /></td>
                                    <td><input data-id="{{ target.getId }}" data-day='friday' value="{{ target.getFriday }}" type="number" class="target-autosave form-control" min="0" /></td>
                                    <td><input data-id="{{ target.getId }}" data-day='saturday' value="{{ target.getSaturday }}" type="number" class="target-autosave form-control" min="0" /></td>
                                    <td><input data-id="{{ target.getId }}" data-day='sunday' value="{{ target.getSunday }}" type="number" class="target-autosave form-control" min="0" /></td>
                                    <td><button data-id="{{ target.getId }}" title="{% lang store_btn_delte_target_title = 'Xoá chỉ tiêu cho sản phẩm này' %}" type="button" class="btn-target-delete btn btn-danger"><i class="fa fa-close"></i></button></td>
                                </tr>
                                {% endfor %}
                                <tr>
                                    <td class="target-no">{{ targetRowCount+1 }}</td>
                                    <td>
                                        <select name="targets[product_ids][]" style="width: 100%;" class="select-product">
                                            <option value="" selected>{% lang store_target_choose_product = 'Nhập tên hoặc mã sản phẩm' %}</option>
                                        </select>
                                    </td>
                                    {% for d in weekdays %}
                                    <td><input type="number" name="targets[{{ d|date('N') }}][]" class="form-control" min="0" /></td>
                                    {% endfor %}
                                    <td><button title="{% lang store_btn_add_target_title = 'Thêm chỉ tiêu sản phẩm cho cửa hàng' %}" type="button" class="btn-target-add btn btn-info"><i class="fa fa-plus"></i></button></td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan=2 align="right">
                                        <p class="inline help-block">{% lang product_quick_create_help = "Không tìm thấy trong danh sách lựa chọn ở trên?" %}</p>
                                        <button data-toggle="modal" data-target="#modal-product" type="button" class="inline btn btn-info"><i class="fa fa-plus"></i> {% lang product_btn_quick_create = "Thêm sản phẩm mới" %}</button>
                                    </td>
                                    <td colspan=8>&nbsp;</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12 form-group">
                        <label>{% lang store_target_saving_type = 'Kiểu lưu' %}</label>
                        {% if store.getId %}
                        <div class="radio">
                            <label class="no-padding">
                                <input type="radio" name="targets[save_type]" value="1"{{ store.getId?' checked':'' }} class="minimal" /> {% lang store_target_saving_type_update = 'Chỉnh sửa' %}
                                <p class="help-block">{% lang store_target_saving_type_update_help = 'Hệ thống sẽ chỉnh sửa lại chỉ tiêu được thiết lập gần nhất của cửa hàng.' %}</p>
                            </label>
                        </div>
                        {% endif %}
                        <div class="radio">
                            <label class="no-padding">
                                <input type="radio" name="targets[save_type]" value="0"{{ store.getId?'':' checked' }} class="minimal" /> {% lang store_target_saving_type_new = 'Thiết lập mới' %}
                                <p class="help-block">{% lang store_target_saving_type_new_help = 'Hệ thống sẽ tạo mới chỉ tiêu của cửa hàng. Chỉ tiêu cũ sẽ được lưu vào lịch sử để dành cho việc báo cáo sau này.' %}</p>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box-footer">
                <div class="pull-right btn-group">
                    {% if not store.getId %}
                    <button type="reset" class="btn btn-default"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</button>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_create = 'Tạo mới' %}</button>
                    {% else %}
                    <a href="{{ MODULE_URL }}" class="btn btn-default"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</a>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_edit = 'Chỉnh sửa' %}</button>
                    {% endif %}
                </div>
            </div>
        </div><!-- /.box -->
    </div>
</form>
{% endblock %}
{% block custom_js %}
{% include 'Store/form.js.tpl' %}
{% include 'Admin/form.modal.tpl' %}
{% include 'Admin/form.modal.js.tpl' %}
{% include 'Product/Form/modal.tpl' %}
{% include 'Product/Form/modal.js.tpl' %}
{% endblock %}
