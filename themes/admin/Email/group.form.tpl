<form id="frm" name="frm" role="form" action="{{ MODULE_URL }}saveGroup{% if group.getId %}/{{ group.getId }}{% endif %}" method="post">
<div class="box">
	<div class="box-header with-border">
        {% if not group.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
        {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
        <h3 class="box-title">
            {% if not group.getId %}{% lang email_group_create_title = 'Thêm nhóm email mới' %}
            {% else %}{% lang email_group_edit_title = 'Chỉnh sửa nhóm email: ' %} <b>{{ group.getTitle }}</b>{% endif %}
        </h3>

        <div id="sticker" class="pull-right">
            <div class="btn-group pull-right">
                <button type="button" name="cancel" class="btn btn-default" onclick="location.href='{{ MODULE_URL }}groups'"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</button>
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
            </div>
        </div>
    </div><!-- .box-header -->

    <div class="box-body">
        <div class="form-group">
            <label for="title">{% lang email_group_title = 'Tiêu đề' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
            <input type="text" class="form-control" id="title" name="title" value="{{ group.getTitle }}">
        </div>
        <div class="form-group">
            <label for="description">{% lang email_group_description = 'Mô tả' %}</label>
            <textarea rows="3" class="form-control" id="description" name="description" placeholder="">{{ group.getDescription|raw }}</textarea>
        </div>
        <div class="form-group">
            <label>{% lang email_group_status = 'Trạng thái' %}</label>
            <div class="checkbox">
                <label class="no-padding">
                    <input type="radio" name="status" class="minimal" value="1"{{ group.getStatus == 1 or not group.getId ? ' checked' }}> {% lang email_group_status_1 = 'Bật' %}
                </label>
                <label>
                    <input type="radio" name="status" class="minimal" value="0"{{ group.getStatus == 0 and group.getId ? ' checked' }}> {% lang email_group_status_0 = 'Tắt' %}
                </label>
            </div>
        </div>
    </div><!-- .box-body -->

    <div class="box-footer">
        <div class="btn-group pull-right">
            <button type="button" name="cancel" class="btn btn-default" onclick="location.href='{{ MODULE_URL }}groups'"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</button>
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
        </div>
    </div>
</div>
</form>