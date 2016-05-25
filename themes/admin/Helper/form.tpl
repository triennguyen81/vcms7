<div class="box box-info">
    <div class="box-header with-border">
        {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
        {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
        <h3 class="box-title">{% if not edit %}{% lang helper_create = "Tạo Nội Dung Hướng Dẫn Mới" %}
            {% else %}{% lang helper_edit = "Chỉnh Nội Dung Hướng Dẫn" %}{% endif %}
        </h3>
    </div>
    <div class="box-body">
        <form action="{{ BASE_URL }}{{ BASE_ADMIN}}?vs=helper/{% if not edit %}index{% else %}edit{% endif %}" method="post">
        {% if helperdata.getId %}<input type="hidden" name="helpers_id" value="{{ helperdata.getId }}" />{% endif %}
        {% if helper_url %}<input type="hidden" name="helper_url" value="{{ helper_url }}" />{% endif %}
        <div class="form-group">
            <label>{% lang helper_title = "Tiêu đề" %}</label>
            <input type="text" class="form-control" name="helpers_title" value="{{ helperdata.getTitle }}" />
        </div>
        <div class="form-group">
            <label>{% lang helper_path = "Đường dẫn" %}</label>
            {% if helper_url %}<input type="text" class="form-control" name="helpers_path" value="{{ helper_url }}" />
            {% else %}<input type="text" class="form-control" name="helpers_path" value="{{ helperdata.getPath }}" />{% endif %}
            <p class="help-block">{% lang helper_path_help = "Nhập vào đường dẫn bắt đầu bằng tên Controller. Ví dụ: Adminmenu/index" %}</p>
        </div>
        <div class="form-group">
            <label>{% lang helper_content = "Nội dung" %}</label>
            <textarea class="vcms-rte" name="helpers_content">{{ helperdata.getContent }}</textarea>
        </div>
    </div>
    <div class="box-footer">
        <button type="submit" name="submit" class="btn btn-primary">
            {% if not edit %}{% lang helper_add_btn = "Thêm mới" %}
            {% else %}{% lang helper_edit_btn = "Sửa" %}{% endif %}
        </button>
        {% if not helper_url %}
            {% if not edit %}<button type="reset" class="btn btn-default pull-right">{% lang helper_cancel_btn = "Bỏ qua" %}</button>
            {% else %}<button type="submit" name="cancel" value="1" class="btn btn-default pull-right">{% lang helper_cancel_btn = "Bỏ qua" %}</button>{% endif %}
        {% endif %}
    </div>
    </form>
</div>
