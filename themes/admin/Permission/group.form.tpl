<div class="box box-info">
    <div class="box-header with-border">
        {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
        {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
        <h3 class="box-title">{% if not edit %}{% lang permission_group_create = 'Tạo nhóm mới' %}
            {% else %}{% lang permission_group_edit = 'Chỉnh sửa nhóm: ' %}<b>{{ group.getTitle }}</b>{% endif %}
        </h3>
    </div>
    <div class="box-body">
        <form action="{{ MODULE_URL }}{% if not edit %}group{% else %}editgroup{% endif %}" method="post">
        {% if group.getId %}<input type="hidden" name="id" value="{{ group.getId }}" />{% endif %}
        <div class="form-group">
            <label>{% lang permission_group_title = 'Tên nhóm' %}</label>
            <input type="text" class="form-control" name="title" value="{{ group.getTitle }}" />
        </div>
        <div class="form-group">
            <label>{% lang permission_group_desc = 'Mô tả' %}</label>
            <textarea name="description" class="form-control" row="5">{{ group.getDescription }}</textarea>
        </div>
        <div class="form-group">
            <label>{% lang permission_default_route = 'Đường dẫn mặc định' %}</label>
            <input type="text" class="form-control" name="default_route" value="{{ group.getDefaultRoute }}" />
            <p class="help-block">{% lang permission_default_route_help = 'Trường hợp nhóm người dùng không có quyền sử dụng module mặc định. Sau khi đăng nhập sẽ được chuyển hướng đến đây.' %}</p>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>{% lang permission_group_view_in_admin = 'Thêm/sửa người dùng' %}</label>
                    <div class="radio">
                        <label class="no-padding">
                            <input type="radio" name="view_in_admin_form" value="1"{{ group.getViewInAdminForm or group.getViewInAdminForm is not defined ? 'checked="checked"' }} class="minimal" /> {% lang permission_group_visible = 'Hiển thị' %}
                        </label>
                    </div>
                    <div class="radio">
                        <label class="no-padding">
                            <input type="radio" name="view_in_admin_form" value="0"{{ group.getViewInAdminForm is defined and group.getViewInAdminForm == 0 ? 'checked="checked"' }} class="minimal" /> {% lang permission_group_invisible = 'Ẩn' %}
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>{% lang permission_group_view_in_other = 'Nơi khác' %}</label>
                    <div class="radio">
                        <label class="no-padding">
                            <input type="radio" name="view_in_other" value="1"{{ group.getViewInOther or group.getViewInOther is not defined ? 'checked="checked"' }} class="minimal" /> {% lang permission_group_visible = 'Hiển thị' %}
                        </label>
                    </div>
                    <div class="radio">
                        <label class="no-padding">
                            <input type="radio" name="view_in_other" value="0"{{ group.getViewInOther is defined and group.getViewInOther == 0 ? 'checked="checked"' }} class="minimal" /> {% lang permission_group_invisible = 'Ẩn' %}
                        </label>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-group">
            <label>{% lang permission_group_status = 'Trạng thái' %}</label>
            <div class="radio">
                <label class="no-padding">
                    <input type="radio" name="status" value="1"{{ group.getStatus or group.getStatus is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = 'Kích hoạt' %}
                </label>
            </div>
            <div class="radio">
                <label class="no-padding">
                    <input type="radio" name="status" value="0"{{ group.getStatus is defined and group.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = 'Vô hiệu hóa' %}
                </label>
            </div>
        </div>
    </div>
        <div class="box-footer">
            <a href="{{ MODULE_URL }}group" class="btn btn-default"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</a>
            <button type="submit" name="submit" class="btn btn-primary pull-right"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
        </div>
    </form>
</div>
