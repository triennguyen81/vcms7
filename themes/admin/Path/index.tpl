{% extends 'layout.tpl' %}
{% block header %}{% lang path_index_header = "Quản lý đường dẫn hệ thống" %} {% endblock %}
{% block custom_css %}
<style>
@media(min-width: 1377px){
    div.btn-padding {
        width: 100%;
        height: 25px;
    }
}
</style>
{% endblock %}
{% block body %}
<div class="col-md-12">
<div class="box box-info{% if not edit %} collapsed-box{% endif %}">
    <div class="box-header with-border">
        {% if not edit %}<i data-widget="collapse" class="fa fa-plus-circle text-light-blue"></i>
        {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
        <h3 class="box-title">{% if not edit %}{% lang path_create = "Tạo Đường Dẫn Mới" %}
            {% else %}{% lang path_edit = "Chỉnh Sửa Đường Dẫn" %}{% endif %}
        </h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-{% if not edit %}plus{% else %}minus{% endif %}"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
        </div>
    </div>
    <div class="box-body">
        <form action="{{ MODULE_URL }}index" method="post">
        {% if data.getId %}<input type="hidden" name="paths_id" value="{{ data.getId }}" />{% endif %}
        <div class="col-md-4">
            <div class="form-group">
                <label>{% lang path_real = "Đường dẫn nguồn" %}</label>
                <input type="text" class="form-control" name="paths_real" value="{{ data.getReal }}" />
                <p class="help-block">{% lang path_real_help = "Đường dẫn theo module hệ thống. Ví dụ: products/detail/123" %}</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label>{% lang path_alias = "Đường dẫn đích" %}</label>
                <input type="text" class="form-control" name="paths_alias" value="{{ data.getAlias }}" />
                <p class="help-block">{% lang path_alias_help = "Đường dẫn hiển thị. Lưu ý: Hệ thống sẽ tự động điều chỉnh nếu đường dẫn bị trùng lặp. Ví dụ: san-pham/ten-san-pham" %}</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="btn-padding"></div>
            <button type="submit" name="submit" class="btn btn-primary">
                {% if not edit %}{% lang path_add_btn = "Thêm mới" %}
                {% else %}{% lang path_edit_btn = "Sửa" %}{% endif %}
            </button>
            {% if not edit %}<button type="reset" class="btn btn-default">{% lang path_cancel_btn = "Bỏ qua" %}</button>
            {% else %}<button type="submit" name="cancel" value="1" class="btn btn-default">{% lang path_cancel_btn = "Bỏ qua" %}</button>{% endif %}
        </div>
    </div>
    </form>
    </div>
</div>
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang path_current_list = "Danh sách đường dẫn" %}</h3>
            <div class="col-md-6 pull-right">
                <form method="post" action="{{ MODULE_URL }}search">
                    <div class="input-group">
                    	<input name="keyword" class="form-control" placeholder="{% lang noedit path_search_placeholder = "Nhập vào đường dẫn cần tìm" %}" value="{{ REQUEST.post('keyword') }}" />
                    	<span class="input-group-btn">
                    		<button class="btn btn-default"><i class="fa fa-search"></i></button>
                    	</span>
                    </div>
                </form>
            </div>
        </div>
        <div class="box-body no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                <th style="width: 40px;">{% lang path_id = "ID" %}</th>
                <th>{% lang path_real %}</th>
                <th>{% lang path_alias %}</th>
                <th style="width: 100px;">{% lang path_type = "Loại" %}</th>
                <th style="width: 40px">{% lang path_delete_action = "Xoá" %}</th>
            </tr>

            {% if SESSION.get('path_view_type') == 'content' %}
                {% include 'Path/content.tpl' %}
            {% else %}
                {% include 'Path/redirect.tpl' %}
            {% endif %}

            </table>
        </div>
        <div class="box-footer">
            <a title="{% lang noedit path_view_switch = "Chuyển đổi kiểu hiển thị theo nội dung hoặc nguồn/đích" %}" href="{{ MODULE_URL }}switchview" class="btn btn-default">
            {% if SESSION.get('path_view_type') == 'content' %}<i class="fa fa-arrows-v"></i>
            {% else %}<i class="fa fa-arrows-h"></i>{% endif %}</a>
            {% include 'partials/paging.tpl' %}
        </div>
    </div>
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/editable.tpl' %}
{% include 'partials/confirm.tpl' %}
{% endblock %}
