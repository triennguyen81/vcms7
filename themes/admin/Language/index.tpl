{% extends 'layout.tpl' %}
{% block header %}{% lang language_index_header = "Quản lý ngôn ngữ" %} {% endblock %}
{% block body %}
{% if not edit %}
    {% hasperm 'language/add' %}
        {% include 'Language/form.tpl' %}
    {% endperm %}
{% else %}
    {% hasperm 'language/edit' %}
        {% include 'Language/form.tpl' %}
    {% endperm %}
{% endif %}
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
                    <th><hasperm>{% lang language_status %}</hasperm></th>
                {% endperm %}
                <th style="width: 90px">{% lang language_view_admin_action = "Xem Admin" %}</th>
                <th style="width: 90px">{% lang language_view_public_action = "Xem Public" %}</th>
                {% hasperm 'language/edit' %}<th style="width: 40px"><hasperm>{% lang language_edit_action = "Sửa" %}</hasperm></th>{% endperm %}
                {% hasperm 'language/delete' %}<th style="width: 40px"><hasperm>{% lang language_delete_action = "Xoá" %}</hasperm></th>{% endperm %}
            </tr>
            {% for language in languages %}
                {% if language.getStatus or ADMIN.hasPermission('language/setstatus') %}
                <tr>
                    <td><a title="{% lang noedit language_view_public_title = "Xem và chỉnh sủa ngôn ngữ Public" %}" href="{{ MODULE_URL }}viewpublic/{{ language.getId() }}">{{ language.getName }}</a></td>
                    <td>{{ language.getCode }}</td>
                    <td>{{ language.getNative }}</td>
                    <td><a href="{{ MODULE_URL }}export/{{ language.getId }}"<i class="fa fa-2x fa-arrow-circle-up text-green"></i></a> &nbsp;
                    <i class="fa fa-2x fa-arrow-circle-down text-green"></i></td>
                    {% hasperm 'nolock' 'language/edit' %}
                        <td id="td-{{ language.getId }}"><hasperm>{% if language.getStatus %}<a href="javascript:setStatus({{ language.getId }},'disable')" title="{% lang noedit global_btn_active = "Trạng thái đang bật, bấm vào đây để TẮT" %}"><i class="fa fa-2x fa-toggle-on">
                        {% else %}<a href="javascript:setStatus({{ language.getId }},'enable')" title="{% lang noedit global_btn_disable = "Trạng thái đang tắt, bấm vào đây để BẬT" %}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a></hasperm></td>
                    {% endperm %}
                    <td class="text-center"><a title="{% lang noedit language_view_admin_title = "Xem và chỉnh sủa ngôn ngữ Admin" %}" href="{{ MODULE_URL }}viewadmin/{{ language.getId() }}"><i class="fa fa-2x fa-bars">&nbsp;</i></a></td>
                    <td class="text-center"><a title="{% lang noedit language_view_public_title = "Xem và chỉnh sủa ngôn ngữ Public" %}" href="{{ MODULE_URL }}viewpublic/{{ language.getId() }}"><i class="text-green fa fa-2x fa-bars">&nbsp;</i></a></td>
                    {% hasperm 'nolock' 'language/edit' %}<td><hasperm><a href="{{ MODULE_URL }}edit/{{ language.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></hasperm></td>{% endperm %}
                    {% hasperm 'nolock' 'language/delete' %}<td><hasperm><a href="{{ MODULE_URL }}delete/{{ language.getId }}"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></hasperm></td>{% endperm %}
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
