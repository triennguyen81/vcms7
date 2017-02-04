<form id="frm" action="{{ MODULE_URL }}save/{{ adminmenu.getId }}" method="post">
{% if adminmenu.getId %}<input type="hidden" name="id" value="{{ adminmenu.id }}" />{% endif %}
<div class="box box-info">
    <div class="box-header with-border">
        {% if not adminmenu.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
        {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
        <h3 class="box-title">{% if not adminmenu.getId %}{% lang adminmenu_create = "Tạo Menu mới" %}
            {% else %}{% lang adminmenu_edit = "Chỉnh Sửa Menu: " %}<b>{{ adminmenu.title }}</b>{% endif %}
        </h3>
    </div>
    <div class="box-body">
        <div class="form-group">
            <label>{% lang adminmenu_title = "Tiêu đề" %}  <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
            <input type="text" class="form-control" name="title" value="{% if title is not empty %}{{ title }}{% else %}{{ adminmenu.title }}{% endif %}" />
        </div>
        <div class="form-group">
            <label>{% lang adminmenu_parent = "Menu cha" %}</label>
            <select class="form-control" name="parent_id">
                <option value="0">{% lang adminmenu_root = "Root" %}</option>
                {% for key, menu in items %}
                <option value="{{ menu.getId }}"{% if menu.getId == adminmenu.getParentId %} selected{% endif %}>{{ menu.getTitle('- ') }}</option>
                {% endfor %}
            </select>
            <p class="help-block">{% lang adminmenu_parent_help = "Chọn menu cha" %}</p>
        </div>
        <div class="form-group">
            <label>{% lang adminmenu_path = "Đường dẫn" %}</label>
            <input type="text" class="form-control" name="path" value="{{ adminmenu.getPath }}" />
            <p class="help-block">{% lang adminmenu_path_help = "Nhập vào đường dẫn bắt đầu bằng tên Controller. Ví dụ: Adminmenu/index" %}</p>
        </div>
        <div class="form-group">
            <label>{% lang adminmenu_icon = "Biểu tượng" %}</label>
            <!-- Button tag -->
            <!--<div id="icon" data-icon="{{ adminmenu.icon }}" role="iconpicker" data-footer="false" name="icon" data-iconset="fontawesome" data-rows="2" data-cols="12" data-unselected-class="btn-info">
            </div>-->
            <div class="button"><button id="icon" class="btn btn-info" role="iconpicker" data-icon="" name="icon" data-iconset="fontawesome" data-unselected-class="btn-info" data-cols="10"></button>
            </div>
        </div>
        <div class="form-group">
            <label>{% lang adminmenu_order = "Thứ tự" %}</label>
            <input type="text" class="form-control" name="order" value="{{ adminmenu.getOrder }}" />
            <p class="help-block">{% lang adminmenu_order_help = "Nhập vào số thứ tự để sắp xếp. Thứ tự càng cao sẽ được ưu tiên sắp xếp trước."%}</p>
        </div>
        <div class="form-group">
            <label>{% lang adminmenu_status = "Trạng thái" %}</label>
            <div class="radio">
                <label class="no-padding">
                    <input type="radio" name="status" value="1"{{ adminmenu.getStatus or adminmenu.getStatus is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = "Kích hoạt" %}
                </label>
            </div>
            <div class="radio">
                <label class="no-padding">
                    <input type="radio" name="status" value="0"{{ adminmenu.getStatus is defined and adminmenu.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = "Vô hiệu hóa" %}
                </label>
            </div>
        </div>
    </div><!-- .box-body -->
    <div class="box-footer">
        <button type="submit" name="submit" class="btn btn-primary">
            {% if not adminmenu.getId %}{% lang adminmenu_add_btn = "Thêm mới" %}
            {% else %}{% lang adminmenu_edit_btn = "Sửa" %}{% endif %}
        </button>
        {% if not adminmenu.getId %}<button type="reset" class="btn btn-default pull-right">{% lang adminmenu_cancel_btn = "Bỏ qua" %}</button>
        {% else %}<a href="{{ MODULE_URL }}" class="btn btn-default pull-right" title="{% lang noedit global_cancel_button = "Bỏ qua" %}">{% lang global_cancel_button = "Bỏ qua" %}</a>{% endif %}
    </div><!-- .box-footer -->
</div>
</form>
