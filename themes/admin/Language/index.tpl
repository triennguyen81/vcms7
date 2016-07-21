{% extends 'layout.tpl' %}
{% block header %}{% lang language_index_header = "Quản lý ngôn ngữ" %} {% endblock %}
{% block body %}
{% hasperm 'language/edit' 'language/add' %}
<div class="col-md-4">
    <div class="box box-info">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">{% if not edit %}{% lang language_create = "Tạo Ngôn Ngữ Mới" %}
                {% else %}{% lang language_edit = "Chỉnh Sửa Ngôn Ngữ: " %}<b>{{ languagedata.getName }}</b>{% endif %}
            </h3>
        </div>
        <form action="{{ MODULE_URL }}{% if not edit %}index{% else %}edit{% endif %}" method="post">
            <div class="box-body">
                {% if languagedata.getId %}<input type="hidden" name="languages_id" value="{{ languagedata.getId }}" />{% endif %}
                <div class="form-group">
                    <label>{% lang language_name = "Ngôn ngữ" %}</label>
                    <input type="text" class="form-control" name="languages_name" value="{{ languagedata.getName }}" />
                    <p class="help-block">{% lang language_name_help = "Tên ngôn ngữ bằng tiếng Anh. Ví dụ: English, Vietnamese,..." %}</p>
                </div>
                <div class="form-group">
                    <label>{% lang language_code = "Mã ngôn ngữ" %}</label>
                    <input type="text" class="form-control" name="languages_code" value="{{ languagedata.getCode }}" />
                    <p class="help-block">{% lang language_code_help = "Mã ngôn ngữ theo chuẩn quốc tế. Ví dụ: en, vi,..." %}</p>
                </div>
                <div class="form-group">
                    <label>{% lang language_native = "Tên theo ngôn ngữ" %}</label>
                    <input type="text" class="form-control" name="languages_native" value="{{ languagedata.getNative }}" />
                    <p class="help-block">{% lang language_native_help = "Tên ngôn ngữ theo ngôn ngữ đó. Ví dụ: Tiếng Việt,..." %}</p>
                </div>
                <div class="form-group">
                    <label>{% lang language_status = "Trạng thái" %}</label>
                        <div class="checkbox">
                          <input class="minimal" type="checkbox" name="languages_status"{% if languagedata.getStatus %} checked{% endif %}> {% lang language_active = "Kích hoạt" %}
                      </div>
                </div>
            </div>
            <div class="box-footer">
                <button type="submit" name="submit" class="btn btn-primary">
                    {% if not edit %}{% lang language_add_btn = "Thêm mới" %}
                    {% else %}{% lang language_edit_btn = "Sửa" %}{% endif %}
                </button>
                {% if not edit %}<button type="reset" class="btn btn-default pull-right">{% lang language_cancel_btn = "Bỏ qua" %}</button>
                {% else %}<button type="submit" name="cancel" value="1" class="btn btn-default pull-right">{% lang language_cancel_btn = "Bỏ qua" %}</button>{% endif %}
            </div>
        </form>
    </div>
</div>
{% endperm %}

<div class="col-md-8">
    {% include 'Language/quicksearch.tpl' %}
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang language_current_list = "Danh Sách Ngôn Ngữ" %}</h3>
        </div>
        <div class="box-body no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                <th>{% lang language_name %}</th>
                <th>{% lang language_code %}</th>
                <th>{% lang language_native %}</th>
                <th>{% lang language_imex = "Export/Import" %}</th>
                {% hasperm 'language/edit' %}
                    <th>{% lang language_status %}</th>
                {% endperm %}
                <th style="width: 90px">{% lang language_view_admin_action = "Xem Admin" %}</th>
                <th style="width: 90px">{% lang language_view_public_action = "Xem Public" %}</th>
                {% hasperm 'language/edit' %}<th style="width: 40px">{% lang language_edit_action = "Sửa" %}</th>{% endperm %}
                {% hasperm 'language/delete' %}<th style="width: 40px">{% lang language_delete_action = "Xoá" %}</th>{% endperm %}
            </tr>
            {% for language in languages %}
                {% if language.getStatus or ADMIN.hasPermission('language/setstatus') %}
                <tr>
                    <td><a title="{% lang noedit language_view_public_title = "Xem và chỉnh sủa ngôn ngữ Public" %}" href="{{ MODULE_URL }}viewpublic/{{ language.getId() }}">{{ language.getName }}</a></td>
                    <td>{{ language.getCode }}</td>
                    <td>{{ language.getNative }}</td>
                    <td><a href="{{ MODULE_URL }}export/{{ language.getId }}"<i class="fa fa-2x fa-arrow-circle-up text-green"></i></a> &nbsp;
                    <i class="fa fa-2x fa-arrow-circle-down text-green"></i></td>
                    {% hasperm 'language/edit' %}
                        <td id="td-{{ language.getId }}">{% if language.getStatus %}<a href="javascript:setStatus({{ language.getId }},'disable')" title="{% lang noedit global_btn_active = "Trạng thái đang bật, bấm vào đây để TẮT" %}"><i class="fa fa-2x fa-toggle-on">
                        {% else %}<a href="javascript:setStatus({{ language.getId }},'enable')" title="{% lang noedit global_btn_disable = "Trạng thái đang tắt, bấm vào đây để BẬT" %}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a></td>
                    {% endperm %}
                    <td class="text-center"><a title="{% lang noedit language_view_admin_title = "Xem và chỉnh sủa ngôn ngữ Admin" %}" href="{{ MODULE_URL }}viewadmin/{{ language.getId() }}"><i class="fa fa-2x fa-bars">&nbsp;</i></a></td>
                    <td class="text-center"><a title="{% lang noedit language_view_public_title = "Xem và chỉnh sủa ngôn ngữ Public" %}" href="{{ MODULE_URL }}viewpublic/{{ language.getId() }}"><i class="text-green fa fa-2x fa-bars">&nbsp;</i></a></td>
                    {% hasperm 'language/edit' %}<td><a href="{{ MODULE_URL }}edit/{{ language.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>{% endperm %}
                    {% hasperm 'language/delete' %}<td><a href="{{ MODULE_URL }}delete/{{ language.getId }}"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>{% endperm %}
                </tr>
                {% endif %}
            {% endfor %}
        </div>
    </div>
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/setStatus.tpl' %}
{% endblock %}
