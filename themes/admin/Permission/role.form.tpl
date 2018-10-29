<div class="col-md-4">
<div class="box box-info">
    <div class="box-header with-border">
        {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
        {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
        <h3 class="box-title">{% if not edit %}{% lang permission_role_create = 'Tạo nhóm quyền mới' %}
            {% else %}{% lang permission_role_edit = 'Chỉnh sửa nhóm quyền: ' %}<b>{{ roledata.getTitle }}</b>{% endif %}
        </h3>
    </div>
    <div class="box-body">
        <form action="{{ MODULE_URL }}{% if not edit %}role{% else %}editrole{% endif %}" method="post">
        {% if roledata.getId %}<input type="hidden" name="roles_id" value="{{ roledata.getId }}" />{% endif %}
        <div class="form-group">
            <label>{% lang permission_role_title = 'Tên nhóm quyền' %}</label>
            <input type="text" class="form-control" name="title" value="{{ roledata.getTitle }}" />
        </div>
        <div class="form-group">
            <label>{% lang permission_role_desc = 'Mô tả' %}</label>
            <textarea name="description" class="form-control" row="5">{{ roledata.getDescription }}</textarea>
        </div>
        {% if groups %}
        <div class="form-group">
            <label for="group_ids[]">{% lang permission_role_group = 'Nhóm' %}</label>
            <select class="form-control" name="group_ids[]" multiple="multiple">
            {% for group in groups %}
                <option value="{{ group.getId }}"{% if roledata.hasGroup(group.getId) %} selected{% endif %}>{{ group.getTitle }}</option>
            {% endfor %}
            </select>
        </div>
        {% endif %}
        <div class="form-group">
            <label>{% lang permission_role_status = 'Trạng thái' %}</label>
                <div class="checkbox">
                  <input value="1" class="minimal" type="checkbox" name="status"{% if roledata.getStatus %} checked{% endif %}> {% lang permission_role_active = 'Kích hoạt' %}
              </div>
        </div>
    </div>
        <div class="box-footer">
            <button type="submit" name="submit" class="btn btn-primary">
                {% if not edit %}{% lang permission_role_add_btn = 'Thêm' %}
                {% else %}{% lang permission_role_edit_btn = 'Sửa' %}{% endif %}
            </button>
            {% if not edit %}<button type="reset" class="btn btn-default pull-right">{% lang permission_role_cancel_btn = 'Bỏ qua' %}</button>
            {% else %}<button type="submit" name="cancel" value="1" class="btn btn-default pull-right">{% lang permission_role_cancel_btn = 'Bỏ qua' %}</button>{% endif %}
        </div>
    </form>
    </div>
</div>
