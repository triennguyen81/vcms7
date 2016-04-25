{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">
.project-container {
    overflow: scroll;
    height: 120px;
    border: 1px solid #ccc;
    padding: 5px 0px 0px 10px;
}
</style>
{% endblock %}
{% block header %}
    {% if not edit %}{% lang project_website_form_header = "Thêm website mới" %}
    {% else %}{% lang project_website_edit_header = "Chỉnh sửa thông tin website" %}{% endif %}
{% endblock %}
{% block body %}
<div class="col-md-12">
    <form action="{{ MODULE_URL }}{% if not edit %}website{% else %}editwebsite{% endif %}" method="post">
    {% if data.getId %}<input type="hidden" name="websites_id" value="{{ data.getId }}" />{% endif %}
    <div class="box box-info">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">{% if not edit %}{% lang project_create = "Tạo Website Mới" %}
                {% else %}{% lang project_edit = "Chỉnh Sửa Website" %}{% endif %}
            </h3>
        </div>
        <div class="box-body">
            <div class="col-md-8">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>{% lang project_website_name = "Tên website" %}</label>
                        <input placeholder="{% lang noedit project_website_name_placeholder = "Nhập vào tên website" %}" type="text" class="form-control" name="websites_name" value="{{ data.getName }}" />
                        <p class="help-block">{% lang project_website_name_help = "Ví dụ: Viet Solution." %}
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>{% lang project_website_home = "Trang chủ" %}</label>
                        <input placeholder="{% lang noedit project_website_home_placeholder = "Nhập vào trang chủ" %}" type="text" class="form-control" name="websites_homepage" value="{{ data.getHomepage }}" />
                        <p class="help-block">{% lang project_website_home_help = "Ví dụ: www.vietsol.net." %}
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>{% lang project_website_launch = "Ngày hoạt động" %}</label>
                        <input placeholder="{{ SETTING.s('datetime_forminput_format',"dd/mm/yyyy") }}" type="text" class="datepicker form-control" name="websites_launched_date" value="{{ data.getLaunchedDate }}" />
                        <p class="help-block">{% lang project_website_launch_help = "Ngày website bắt đầu hoạt động trên Internet." %}
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>{% lang project_website_domainage = "Tuổi đời tên miền" %}</label>
                        <input placeholder="{{ SETTING.s('datetime_forminput_format',"dd/mm/yyyy") }}" type="text" class="datepicker form-control" name="websites_domain_age" value="{{ data.getDomainAge }}" />
                        <p class="help-block">{% lang project_website_domainage_help = "Thời điểm tên miền được khởi tạo." %}
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>{% lang project_website_description = "Mô tả website" %}</label>
                        <textarea rows=7 name="websites_description" class="form-control">{{ data.getDescription }}</textarea>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>{% lang project_website_keywords = "Danh sách từ khoá" %}</label>
                        <textarea placeholder="{% lang noedit project_website_keyword_placeholder = "keyword = landing page url" %}" name="websites_keywords" rows=5 class="form-control"></textarea>
                        <p class="help-block">{% lang project_website_keyword_help = "Thêm từ khoá mới cho website. Mỗi từ khoá tương ứng với một url landing page trên cùng một dòng." %}
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>{% lang project_website_project = "Dự án" %}</label>
                    <div class="project-container">
                        <ul class="check-list">
                        {% for row in projects %}
                        <li><input{% if data.hasProject(row.getId) %} checked{% endif %} name="websites_projects[]" value="{{ row.getId }}" type="checkbox" class="minimal" /> &nbsp; {{ row.getName }}</li>
                        {% endfor %}
                        </ul>
                    </div>
                    <p class="help-block">{% lang project_website_project_help = "Chọn các dự án được triển khai cho website này" %}</p>
                </div>
                <div class="form-group">
                    <label>{% lang project_website_category = "Lĩnh vực" %}</label>
                    {% set fieldName = 'websites_fields' %}
                    {% set labels = fields %}
                    {% include 'Label/checklist.tpl' %}
                    <p class="help-block">{% lang project_website_category_help = "Lĩnh vực mà website đang có." %}</p>
                </div>
                <div class="col-md-12">
                    <div class="row">
                        <button type="submit" name="submit" class="btn btn-primary">
                            {% if not edit %}{% lang project_add_btn = "Thêm" %}
                            {% else %}{% lang project_edit_btn = "Sửa" %}{% endif %}
                        </button>
                        <div class="pull-right">
                            <a onclick="location.href='{{ MODULE_URL }}website'" class="btn btn-default">{% lang global_cancel_button = "Bỏ qua" %}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- .box-body -->
        <div class="box-footer">
        </div><!-- .box-footer -->
    </div>
    </form>
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/date.picker.tpl' %}
{% endblock %}
