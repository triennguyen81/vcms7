<form action="{{ MODULE_URL }}type/save/{{ type.getId?type.getId }}" method="post">
<div class="box box-info">
    <div class="box-header with-border">
        {% if not type.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
        {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
        <h3 class="box-title">{% if not type.getId %}{% lang file_type_create = 'Tạo loại file mới' %}
            {% else %}{% lang file_type_edit = 'Chỉnh sửa loại file' %}<b>{{ type.admin_menus_title }}</b>{% endif %}
        </h3>
    </div>
    <div class="box-body">
        <div class="form-group">
            <label>{% lang file_type_name = 'Tên loại file' %} <small class="label bg-red">{{ LANG.t('global_required', 'Bắt buộc') }}</small></label>
            <input type="text" class="form-control" name="name" value="{{ type.getName }}" />
            <p class="help-block">{% lang file_type_name_help = 'Ví dụ: Image JPEG.' %}</p>
        </div>
        <div class="form-group">
            <label>{% lang file_type_extension = 'Phần mở rộng của file' %} <small class="label bg-red">{{ LANG.t('global_required', 'Bắt buộc') }}</small></label>
            <input type="text" class="form-control" name="extension" value="{{ type.getExtension }}" />
            <p class="help-block">{% lang file_type_extension_help = 'Chỉ chấp nhận các ký tự chữ và số' %}</p>
        </div>
        <div class="form-group">
            <label>{% lang file_type_mime_type = 'Mime type' %} <small class="label bg-red">{{ LANG.t('global_required', 'Bắt buộc') }}</small></label>
            <input type="text" class="form-control" name="mime_type" value="{{ type.getMimeType }}" />
        </div>
        <div class="form-group">
            <label>{% lang file_type_object = 'Đối tượng vận hành file' %} <small class="label bg-red">{{ LANG.t('global_required', 'Bắt buộc') }}</small></label>
            <input type="text" class="form-control" name="object" value="{{ type.getObject }}" />
            <p class="help-block">{% lang file_type_object_help = 'Nhập tên class đối tượng xử lý cho file. Ví dụ: Image, Excel, Word...' %}</p>
        </div>
        <div class="row">
            <div class="form-group col-md-6">
                <label>{% lang file_type_icon = 'Biểu tượng' %}</label>
                <div class="button"><button id="file-type-icon" class="btn btn-info" role="iconpicker" data-icon="" name="icon" data-iconset="fontawesome" data-unselected-class="btn-info" data-cols="10"></button>
                </div>
            </div>
            <div class="form-group col-md-6">
                <label>{% lang file_type_status = 'Trạng thái' %}</label>
                <div class="radio">
                    <label class="no-padding">
                        <input class="minimal" type="radio" name="status" value="1"{{ type.getStatus or type.getStatus is not defined ? 'checked="checked"' }} /> {% lang global_enable = 'Kích hoạt' %}
                    </label>
                </div>
                <div class="radio">
                    <label class="no-padding">
                        <input class="minimal" type="radio" name="status" value="0"{{ type.getStatus is defined and type.getStatus == 0 ? 'checked="checked"' }} /> {% lang global_disable = 'Vô hiệu hóa' %}
                    </label>
                </div>
            </div>
        </div>
        <div class="form-group">
            <label>{% lang file_type_upload_type = 'Cho phép upload' %}</label>
            <div class="row">
                <div class="col-md-4">
                    <div class="radio">
                        <label class="no-padding">
                            <input class="minimal" type="radio" name="upload_type" value="0"{{ type.getUploadType is defined and type.getUploadType == 0?'checked="checked"' }} /> {% lang file_type_upload_type_none = 'Không' %}
                        </label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="radio">
                        <label class="no-padding">
                            <input class="minimal" type="radio" name="upload_type" value="1"{{ type.getUploadType or type.getUploadType is not defined?'checked="checked"' }} /> {% lang file_type_upload_type_admin = 'Admin' %}
                        </label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="radio">
                        <label class="no-padding">
                            <input class="minimal" type="radio" name="upload_type" value="2"{{ type.getUploadType is defined and type.getUploadType == 2?'checked="checked"' }} /> {% lang file_type_upload_type_public = 'Public' %}
                        </label>
                    </div>
                </div>
            </div>
            <p class="help-block">{% lang file_type_upload_type_help = 'Chọn kiểu upload để bảo mật hệ thống tốt hơn.' %}</p>
        </div>
    </div>
    <div class="box-footer">
        <div class="pull-right btn-group">
            {% if not type.getId %}<button type="reset" class="btn btn-default"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</button>
            {% else %}<a href="{{ MODULE_URL }}type" class="btn btn-default" title="{% lang global_btn_cancel = 'Bỏ qua' %}"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</a>{% endif %}
            <button type="submit" name="submit" class="btn btn-primary">
                <i class="fa fa-save"></i> {% if not type.getId %}{% lang global_btn_add = 'Thêm mới' %}
                {% else %}{% lang global_btn_edit = 'Sửa' %}{% endif %}
            </button>
        </div>
    </div>
</div>
</form>
