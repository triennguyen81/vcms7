{% hasperm 'location/edit' 'location/add' %}
<!-- Default box -->
<form id="frm-add-area" name="frm-add-area" role="form" action="{{ MODULE_URL }}save/{{ area.getId }}" method="post">
<div class="box">
    <div class="box-header with-border">
        {% if not area.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
        {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
        <h3 class="box-title">
            {% if area.getId %}{% lang area_create_title = 'Tạo địa danh mới' %}
            {% else %}{% lang area_edit_title = 'Chỉnh sửa địa danh: ' %} <b>{{ area.getTitle }}</b>{% endif %}
        </h3>
        <div id="sticker" class="pull-right">
            <div class="btn-group pull-right">
                {% if area.getId is not empty  %}<button type="reset" name="cancel" class="btn btn-default"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</button>{% endif %}
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
            </div>
        </div>
    </div><!-- .box-header -->
    <div class="box-body">
        <div class="form-group">
            <label for="title">{% lang area_title = 'Tiêu đề' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
            <input type="text" class="form-control inputSlug" id="title" name="title" placeholder="" value="{{ area.getTitle }}">
            <p class="help-block">{% lang area_title_help = 'Tiêu đề hay tên khu vực. Ví dụ: Thành phố Hồ Chí Minh.' %}</p>
        </div>
        <div class="form-group">
            <label>{% lang area_parent_id = 'Khu vực cha' %}</label>
            <select class="form-control" id="parent-id" name="parent_id">
                {% for parent in area.parents %}
                <option value="{{ parent.getId }}" selected>{{ parent.getTitle }}</option>
                {% endfor %}
            </select>
            <p class="help-block">{% lang area_parent_help = 'Để trống nếu là khu vực gốc.' %}</p>
        </div>
        <div class="form-group">
            <label>Chuyển đến vị trí</label>
            <div class="checkbox">
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="status" value="1" class="minimal" /> Đầu tiên
                    </label>
                </div>
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="status" value="2" class="minimal" /> Cuối cùng
                    </label>
                </div>
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="status" value="3" class="minimal" /> Trước
                    </label>
                </div>
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="status" value="4" class="minimal" /> Sau
                    </label>
                </div>
            </div>
        </div>
        {% if SETTING.s('location_area_enable_intro',0) %}
        <div class="form-group">
            <label for="intro">{% lang area_intro = 'Intro' %}</label>
            <textarea rows="3" class="form-control vcms-rte" id="intro" name="intro" placeholder="">{{ area.getIntro }}</textarea>
        </div>
        {% endif %}
        {% if SETTING.s('location_area_file_image' , '0') %}
        <p class="help-block">{% lang location_area_image_help = 'Chọn hình ảnh cho khu vực này.' %}</p>
            {% set fileSettingGroup = REQUEST.vs(2) ~ '_category' %}
            {% include "File/data.tpl" %}
        {% endif %}
        {% if SETTING.s('area_enable_seo',0) %}
        <div class="form-group">
            <label for="slug">{% lang global_slug = 'SEO link' %}</label>
            <input type="text" class="form-control returnSlug" id="slug" name="slug" placeholder="" value="{{ area.getSlug }}"/>
        </div>
        <div class="form-group">
            <label for="title_tag">{% lang global_title_tag = 'Tag tiêu đề' %}</label>
            <input type="text" class="form-control" id="title_tag" name="title_tag" placeholder="" value="{{ area.getTitleTag }}"/>
        </div>
        <div class="form-group">
            <label for="keyword">{% lang global_meta_keyword = 'Thẻ Meta keyword' %}</label>
            <input type="text" class="form-control" id="keyword" name="keyword" placeholder="" value="{{ area.getKeyword }}"/>
        </div>
        <div class="form-group">
            <label for="description">{% lang global_meta_description = 'Thẻ Meta description' %}</label>
            <input type="text" class="form-control" id="description" name="description" placeholder="" value="{{ area.getDescription }}"/>
        </div>
        {% endif %}
        <div class="row">
            <div class="col-xs-4"><label>{% lang area_status = 'Trạng thái' %}</label>
                <div class="checkbox">
                    <div class="radio">
                        <label class="no-padding">
                            <input type="radio" name="status" value="1"{{ area.getStatus or area.getStatus is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = 'Kích hoạt' %}
                        </label>
                    </div>
                    <div class="radio">
                        <label class="no-padding">
                            <input type="radio" name="status" value="0"{{ area.getStatus is defined and area.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = 'Vô hiệu hóa' %}
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- .box-body -->
    <div class="box-footer">
        <div class="btn-group pull-right">
            {% if area.getId is not empty  %}<button type="reset" name="cancel" class="btn btn-default"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</button>{% endif %}
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
        </div>
    </div>
</div>
</form>
<!-- /.box -->
{% endperm %}
