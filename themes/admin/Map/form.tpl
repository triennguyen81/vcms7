<form id="frm" action="{{ MODULE_URL }}save/{{ map.getId }}" method="post">
<div class="box box-info">
    <div class="box-header with-border">
        {% if not map.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
        {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
        <h3 class="box-title">{% if not map.getId %}{% lang map_create = 'Tạo bản đồ mới' %}
            {% else %}{% lang map_edit = 'Sửa bản đồ' %}: <b>{{ map.getTitle }}</b>{% endif %}
        </h3>
    </div>
    <div class="box-body">
        <div class="form-group">
            <label for="map-title">{% lang map_title = 'Tiêu đề' %}  <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
            <input id="map-title" type="text" class="form-control" name="title" value="{{ map.getTitle }}" />
        </div>
        <div class="form-group">
            <label for="map-title">{% lang map_key = 'Key' %}</label>
            <input id="map-key" type="text" class="form-control" name="key" value="{{ map.getKey }}" />
            <p class="help-block">{% lang map_key_help = 'Chuỗi ký tự nhằm dễ nhớ cho việc truy xuất bản đồ' %}</p>
        </div>
        <div class="form-group">
            <label for="map-description">{% lang map_description = 'Mô tả' %}</label>
            <textarea class="form-control" id="map-description" name="description">{{ map.getDescription }}</textarea>
            <p class="help-block">{% lang map_description_help = 'Nhập vào mô tả dễ gợi nhớ' %}</p>
        </div>
        {% fileinput REQUEST.vs(0) = map.getId group = 'image' responsive = false %}
        <div class="form-group">
            <label>{% lang adminmenu_status = 'Trạng thái' %}</label>
            <div class="radio">
                <label class="no-padding">
                    <input type="radio" name="status" value="1"{{ map.getStatus or map.getStatus is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = 'Kích hoạt' %}
                </label>
            </div>
            <div class="radio">
                <label class="no-padding">
                    <input type="radio" name="status" value="0"{{ map.getStatus is defined and map.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = 'Vô hiệu hóa' %}
                </label>
            </div>
        </div>
    </div><!-- .box-body -->
    <div class="box-footer">
        <div class="btn-group pull-right">
            <a href="{{ MODULE_URL }}" class="btn btn-default" title="{% lang noedit global_btn_cancel = 'Bỏ qua' %}"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</a>
            <button type="submit" name="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
        </div>
    </div><!-- .box-footer -->
</div>
</form>
