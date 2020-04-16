<form action="{{ MODULE_URL }}save/{{ credential.getId }}" method="post">
<input type="hidden" name="return" value="{{ returnURL }}">
<div class="box box-info">
    <div class="box-header with-border">
        {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
        {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
        <h3 class="box-title">{% if not credential.getId %}{% lang credential_create = 'Tạo thông tin mới' %}
            {% else %}{% lang credential_edit = 'Sửa thông tin: ' %}<b>{{ credential.getName }}</b>{% endif %}
        </h3>
    </div>
    <div class="box-body">
        <div class="form-group">
            <label>{% lang credential_name = 'Tên' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
            <input type="text" class="form-control" name="name" value="{{ credential.getName }}" />
            <p class="help-block">{% lang credential_name_help = 'Nhập vào tên để dễ phân biệt và ghi nhớ' %}.
        </div>
        <div class="form-group">
            <label>{% lang credential_location = 'Địa chỉ' %}</label>
            <input type="text" class="form-control" name="location" value="{{ credential.getLocation }}" />
            <p class="help-block">{% lang credential_location_help = 'Đường dẫn, địa chỉ đăng nhập, hay thông tin về app.' %}</p>
        </div>
        <div class="form-group">
            <label>{% lang credential_username = 'Tài khoản' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
            <input type="text" class="form-control" name="username" value="{{ credential.getUsername }}" />
            <p class="help-block">{% lang credential_username_help = 'Tên tài khoản đăng nhập.' %}</p>
        </div>
        <div class="form-group">
            <label>{% lang credential_password = 'Mật khẩu' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
            <input type="password" class="form-control" name="password" value="" />
            <p class="help-block">{% lang credential_password_help = 'Mật khẩu đăng nhập.' %}</p>
        </div>
        <div class="form-group">
            <label>{% lang credential_alternative = 'Tài khoản phụ' %}</label>
            <input type="text" class="form-control" name="alternative" value="{{ credential.getAlternative }}" />
            <p class="help-block">{% lang credential_alternative_help = 'Tên tài khoản đăng nhập phụ. Dành cho những app có thể đăng nhập bằng email hoặc username hay mã KH.' %}</p>
        </div>
        <div class="form-group">
            <label>{% lang credential_share_type = 'Chia sẻ' %}</label>
            {% include 'Credential/form.share.tpl' %}
        </div>
        <div class="form-group">
            <label>{% lang credential_description = 'Mô tả' %}</label>
            <textarea rows="3" class="form-control" name="description">{{ credential.getDescription }}</textarea>
            <p class="help-block">{% lang credential_description_help = 'Nhằm giúp dễ hình dung hơn về thông tin đăng nhập hoặc hỗ trợ tìm kiếm.' %}</p>
        </div>

        <div class="form-group">
            <label>{% lang credential_note = 'Ghi chú' %}</label>
            <textarea rows="3" class="form-control" name="note">{{ credential.getNote }}</textarea>
            <p class="help-block">{% lang credential_note_help = 'Ghi chú thêm về tài khoản này.' %}</p>
        </div>
    </div><!-- .box-body -->
    <div class="box-footer">
        <div class="pull-right btn-group">
            <a href="{{ MODULE_URL }}" class="btn btn-default" title="{% lang noedit global_btn_cancel = 'Bỏ qua' %}"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</a>
            <button type="submit" name="submit" class="btn btn-primary">
                <i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}
            </button>
        </div>
    </div><!-- .box-footer -->
</div>
</form>
{% include 'Credential/share.js.tpl' %}