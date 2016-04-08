{% extends 'layout.tpl' %}
{% block header %}{% lang module_index_header = "Quản lý module" %} {% endblock %}
{% block body %}
{% include 'Module/quickcreate.tpl' %}
{% for key, module in modules %}
<div class="col-md-4"><a name="{{ module.getClass }}"></a>
    <div class="box box-default">
        <div class="box-header with-border">
            <h3 class="box-title">{{ module.getTitle }} - v{{ module.getVersion }}</h3>
            <div class="box-tools pull-right">
                {% if not module.isCore  or ADMIN.isRoot %}<a href="#" data-objact="uninstall" data-objname="{{ module.getTitle }}" data-objid="{{ module.getId }}" data-toggle="modal" data-target="#modal-confirm" title="{% lang noedit module_uninstall = "Gỡ bỏ module" %}"><i class="fa text-red fa-close"></i></a>{% endif %}
                {% if module.isUpToDate %}<a href="#" title="{% lang noedit module_is_uptodate = "Module này đã được cập nhật mới nhất" %}"><i class="fa text-green fa-check"></i></a>
                {% else %}<a title="{% lang noedit module_not_uptodate = "Module này cần được cập nhật" %}" href="{{ MODULE_URL }}upgrade/{{ module.getId }}"><i class="text-red fa fa-refresh"></i></a>{% endif %}
                <a href="{{ MODULE_URL }}edit/{{ module.getId }}" title="{% lang noedit module_edit = "Chỉnh sửa" %}"><i class="fa fa-edit"></i></a>
                <a title="{% lang noedit module_setting = "Cấu hình" %}" href="{{ module.getSettingURL }}"><i class="fa fa-cog"></i></a>
            </div>
        </div>
        <div class="box-body">
            {{ module.getDescription }}
        </div>
        <div class="box-footer">
            <div class="row">
                {% if not module.isCore %}
                <div class="col-xs-4">
                    {% if module.isAdmin() %}<a href="{{ MODULE_URL }}disableadmin/{{ module.getId }}" title="{% lang noedit module_disable_admin = "Tắt Admin" %}"><i class="fa fa-toggle-on"></i></a>
                    {% else %}<a href="{{ MODULE_URL }}enableadmin/{{ module.getId }}" title="{% lang noedit module_enable_admin = "Bật Admin" %}"><i class="fa fa-toggle-off"></i></a>{% endif %}
                    <label>{% lang module_admin %}</label>
                </div>
                {% endif %}
                <div class="col-xs-4">
                    {% if module.isPublic() %}<a href="{{ MODULE_URL }}disablepublic/{{ module.getId }}" title="{% lang noedit module_disable_public = "Tắt Public" %}"><i class="fa fa-toggle-on"></i></a>
                    {% else %}<a href="{{ MODULE_URL }}enablepublic/{{ module.getId }}" title="{% lang noedit module_enable_public = "Bật Public" %}"><i class="fa fa-toggle-off"></i></a>{% endif %}
                    <label>{% lang module_public %}</label>
                </div>
                <div class="col-xs-4">
                    {% if module.isActive() %}<a href="{{ MODULE_URL }}disable/{{ module.getId }}" title="{% lang noedit module_disable_status = "Tắt" %}"><i class="fa fa-toggle-on"></i></a>
                    {% else %}<a href="{{ MODULE_URL }}enable/{{ module.getId }}" title="{% lang noedit module_enable_status = "Bật" %}"><i class="fa fa-toggle-off"></i></a>{% endif %}
                    <label>{% lang module_status %}</label>
                </div>
            </div>
        </div>
    </div>
</div>
{% endfor %}
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% endblock %}
