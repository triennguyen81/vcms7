<form id="frm" action="{{ MODULE_URL }}save/{{ bbcode.getId }}" method="post">
<div class="box box-info">
    <div class="box-header with-border">
        {% if not bbcode.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
        {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
        <h3 class="box-title">{% if not bbcode.getId %}{% lang bbcode_create = "Tạo mã mới" %}
            {% else %}{% lang bbcode_edit = "Chỉnh sửa mã: " %}<b>[{{ bbcode.getName }}]</b>{% endif %}
        </h3>
    </div>
    <div class="box-body">
        <div class="form-group">
            <label>{% lang bbcode_title = "Tên mã" %}  <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
            <input type="text" class="form-control" name="title" value="{{ bbcode.getTitle }}" />
            <p class="help-block">Tối đa 128 ký tự. Đặt tên để dễ ghi nhớ hoặc tìm kiếm.</p>
        </div>
        <div class="form-group">
            <label>{% lang bbcode_name = "Mã" %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
            <input type="text" class="form-control" name="name" value="{{ bbcode.getName }}" />
            <p class="help-block">Chỉ chấp nhận dấu - và các ký tự a-z,0-9. Ví dụ: contact-info.
        </div>
        <div class="form-group">
            <label>{% lang bbcode_description = "Mô tả" %}</label>
            <textarea type="text" class="form-control" name="description">{{ bbcode.getDescription }}</textarea>
            <p class="help-block">Mô tả ngắn để dễ ghi nhớ chức năng của mã.</p>
        </div>
        <div class="form-group">
            <label>{% lang bbcode_content = "Nội dung" %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
            <textarea name="content" class="vcms-rte">{{ bbcode.getContent }}</textarea>
            <p class="help-block">Nội dung mà bạn nhập ở đây sẽ được thay thế với mã tương ứng ở trên.</p>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>{% lang bbcode_type = "Thời điểm chuyển đổi" %}</label>
                    <div class="radio">
                        <label class="no-padding">
                            <input type="radio" name="type" value="0"{{ bbcode.getStatus is not defined and bbcode.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> Khi hiển thị
                        </label>
                    </div>
                    <div class="radio">
                        <label class="no-padding">
                            <input type="radio" name="type" value="1"{{ bbcode.getStatus or bbcode.getStatus is defined ? 'checked="checked"' }} class="minimal" /> Khi cập nhật
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>{% lang global_status = "Trạng thái" %}</label>
                    <div class="radio">
                        <label class="no-padding">
                            <input type="radio" name="status" value="1"{{ bbcode.getStatus or bbcode.getStatus is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = "Kích hoạt" %}
                        </label>
                    </div>
                    <div class="radio">
                        <label class="no-padding">
                            <input type="radio" name="status" value="0"{{ bbcode.getStatus is defined and bbcode.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = "Vô hiệu hóa" %}
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- .box-body -->
    <div class="box-footer">
        <div class="btn-group pull-right">
            <a href="{{ MODULE_URL }}" class="btn btn-default" title="{% lang noedit global_btn_cancel = "Bỏ qua" %}"><i class="fa fa-close"></i> {% lang global_btn_cancel = "Bỏ qua" %}</a>
            <button type="submit" name="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = "Lưu" %}</button>
        </div>
    </div><!-- .box-footer -->
</div>
</form>
