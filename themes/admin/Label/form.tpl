{% hasperm 'label/edit' 'label/add' %}
<!-- Default box -->
<div class="box">
    <div class="box-header with-border">
        {% if not label.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
        {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
        <h3 class="box-title">
            {% if not label.getId %}{% lang label_create_title = 'Tạo' %} {{ module.getName }}
            {% else %}{% lang label_edit_title = 'Chỉnh sửa: ' %} <b>{{ label.getTitle }}</b>{% endif %}
        </h3>
    </div>
    <form id="frm-label" role="form" action="{{ MODULE_URL }}save/{{ label.getId }}" method="post">
        <div class="box-body">
            <div class="form-group">
                <label for="title">{% lang label_title = 'Tiêu đề' %} <small class="label bg-red">{% lang label_required = 'Bắt buộc' %}</small></label>
                <input type="text" class="form-control" id="title" name="title" value="{{ label.getTitle }}">
            </div>
            {% if ADMIN.isRoot %}
            <div class="form-group">
                <label for="title">{% lang label_key = 'Khoá' %}</label>
                <input type="text" class="form-control" id="key" name="key" value="{{ label.getKey }}">
                <p class="help-block">{% lang label_key_help = "Lưu ý: Tính năng này chỉ dành cho Root Admin của VCMS để thiết kế thuộc tính." %}
            </div>
            {% endif %}
            {% if SETTING.s(REQUEST.vs(0) ~ '_show_parent', 1) %}
            <div class="form-group">
                <label>{{ module.getName }} {% lang label_parent_id = 'cha' %} <small class="label bg-red">{% lang label_required = 'Bắt buộc' %}</small></label>
                <select class="form-control select2" id="parent_id" name="parent_id">
                    {% for key, row in labels %}
                    <option value="{{ row.getId }}"{% if row.getId == label.getParentId %} selected{% endif %}>{{ row.getLabelTitle() }}</option>
                    {% endfor %}
                </select>
            </div>
            {% endif %}
            <div class="form-group">
                <label for="intro">{{ LANG.t(REQUEST.vs(0) ~ '_intro', 'Mô tả') }}</label>
                <textarea rows="3" class="form-control" id="intro" name="intro" placeholder="">{{ label.getIntro }}</textarea>
            </div>
            {% if SETTING.s(REQUEST.vs(0) ~ '_label_file_image' , '0') %}
                {% fileinput REQUEST.vs(0) = label.getId group = 'image'  %}
            {% endif %}
            <div class="row">
                <div class="col-xs-4"><label>{% lang global_status = 'Trạng thái' %}</label>
                    <div class="checkbox">
                        <!-- <input type="hidden" name="status" value="0"> -->
                        <input type="checkbox" id="status" name="status" class="minimal" value="1" {% if not label.getId or label.getStatus %} checked {% endif %}> {% lang label_active = 'Kích hoạt' %}
                    </div>
                </div>
            </div>
            </div>
        <div class="box-footer">
            <a href="{{ MODULE_URL}}" type="button" class="btn btn-default"><i class="fa fa-close"></i> {% lang global_cancel = 'Bỏ qua' %}</a>
            <button type="submit" class="btn btn-primary pull-right"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
        </div>
        <!-- /.box-footer-->
    </form>
</div>
<!-- /.box -->
{% endperm %}
