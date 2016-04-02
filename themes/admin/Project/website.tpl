{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">
.project-container {
    overflow: scroll;
    height: 100px;
    border: 1px solid #ccc;
    padding: 5px 0px 0px 10px;
}
</style>
{% endblock %}
{% block header %}{% lang project_website_index_header = "Quản lý website" %} {% endblock %}
{% block body %}
<div class="col-md-4">
    <form action="{{ MODULE_URL }}{% if not edit %}website{% else %}edit{% endif %}" method="post">
    <div class="box box-info">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">{% if not edit %}{% lang project_create = "Tạo Website Mới" %}
                {% else %}{% lang project_edit = "Chỉnh Sửa Website" %}{% endif %}
            </h3>
        </div>
        <div class="box-body">
            {% if data.getId %}<input type="hidden" name="websites_id" value="{{ data.getId }}" />{% endif %}
            <div class="form-group">
                <label>{% lang project_website_name = "Tên website" %}</label>
                <input placeholder="{% lang noedit project_website_name_placeholder = "Nhập vào tên website" %}" type="text" class="form-control" name="websites_name" value="{{ data.getName }}" />
                <p class="help-block">{% lang project_website_name_help = "Ví dụ: Viet Solution." %}
            </div>
            <div class="form-group">
                <label>{% lang project_website_home = "Trang chủ" %}</label>
                <input placeholder="{% lang noedit project_website_home_placeholder = "Nhập vào trang chủ" %}" type="text" class="form-control" name="websites_homepage" value="{{ data.getHomepage }}" />
                <p class="help-block">{% lang project_website_home_help = "Ví dụ: www.vietsol.net." %}
            </div>
            <div class="form-group">
                <label>{% lang project_website_description = "Mô tả website" %}</label>
                <textarea name="websites_description" class="form-control">{{ data.getDescription }}</textarea>
            </div>
            <div class="form-group">
                <label>{% lang project_website_project = "Dự án" %}</label>
                <div class="project-container">
                    <ul class="check-list">
                    {% for row in projects %}
                    <li><input name="websites_projects[]" value="{{ row.getId }}" type="checkbox" class="minimal" /> &nbsp; {{ row.getName }}</li>
                    {% endfor %}
                    </ul>
                </div>
                <p class="help-block">{% lang project_website_project_help = "Chọn các dự án được triển khai cho website này" %}</p>
            </div>
            <div class="form-group">
                <label>{% lang project_website_category = "Lĩnh vực" %}</label>
                {% set catprefix = 'websites_' %}
                {% include 'Category/checklist.tpl' %}
                <p class="help-block">{% lang project_website_category_help = "Lĩnh vực mà website đang có." %}</p>
            </div>
            <div class="form-group">
                <label>{% lang project_website_keywords = "Danh sách từ khoá" %}</label>
                <textarea placeholder="{% lang noedit project_website_keyword_placeholder = "keyword = landing page url" %}" name="websites_keywords" rows=5 class="form-control"></textarea>
                <p class="help-block">{% lang project_website_keyword_help = "Thêm từ khoá mới cho website. Mỗi từ khoá tương ứng với một url landing page trên cùng một dòng." %}
            </div>
        </div><!-- .box-body -->
        <div class="box-footer">
            <button type="submit" name="submit" class="btn btn-primary">
                {% if not edit %}{% lang project_add_btn = "Thêm" %}
                {% else %}{% lang project_edit_btn = "Sửa" %}{% endif %}
            </button>
            {% if not edit %}<button type="reset" class="btn btn-default pull-right">{% lang global_cancel_btn = "Bỏ qua" %}</button>
            {% else %}<button onclick="location.href='{{ MODULE_URL }}'" class="btn btn-default pull-right">{% lang global_cancel_button = "Bỏ qua" %}</a>{% endif %}
        </div><!-- .box-footer -->
    </div>
    </form>
</div>
<div class="col-md-8">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang project_website_current_list = "Danh sách Website" %}</h3>
        </div>
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th>{% lang project_website_name %}</th>
                    <th>{% lang project_website_home %}</th>
                    <th style="width: 40px">{% lang project_edit_action = "Sửa" %}</th>
                    <th style="width: 40px">{% lang project_delete_action = "Xoá" %}</th>
                </tr>
                {% for row in list %}
                <tr>
                    <td>{{ row.getName }}</td>
                    <td><a target="_blank" title="{% lang noedit project_website_view = "Xem website" %}: {{ row.getName }}" href="http://{{ row.getHomepage }}"><i class="fa fa-external-link"></i></a> {{ row.getHomepage }}</td>
                    <td><a href="{{ MODULE_URL }}editwebsite/{{ row.getId() }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                    <td><a data-objact="deletewebsite" data-objname="{{ row.getName }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                </tr>
                {% endfor %}
            </table>
        </div><!-- .box-body -->
    </div><!-- .box-info -->
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% endblock %}
