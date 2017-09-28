<div class="col-md-8">
    {% include 'Language/quicksearch.tpl' %}
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang language_current_list = "Danh Sách Ngôn Ngữ" %}</h3>
        </div>
        <div class="box-body no-padding">
            <table class="table table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        <th>{% lang language_name %}</th>
                        <th>{% lang language_code %}</th>
                        <th>{% lang language_native %}</th>
                        {% if ADMIN.isRoot %}<th>{% lang language_imex = "Export/Import" %}</th>{% endif %}
                        {% hasperm 'language/edit' %}<th><hasperm>{% lang language_status %}</hasperm></th>{% endperm %}
                        <th style="width: 90px">{% lang language_view_admin_action = "Xem Admin" %}</th>
                        <th style="width: 90px">{% lang language_view_public_action = "Xem Public" %}</th>
                        {% hasperm 'language/edit' %}<th style="width: 40px"><hasperm>{% lang language_edit_action = "Sửa" %}</hasperm></th>{% endperm %}
                        {% hasperm 'language/delete' %}<th style="width: 40px"><hasperm>{% lang language_delete_action = "Xoá" %}</hasperm></th>{% endperm %}
                    </tr>
                </thead>
                <tbody>
                {% for language in languages %}
                    {% if language.getStatus or ADMIN.hasPermission('language/setstatus') %}
                    <tr>
                        <td><a title="{% lang noedit language_view_public_title = "Xem và chỉnh sủa ngôn ngữ Public" %}" href="{{ MODULE_URL }}viewpublic/{{ language.getId() }}">{{ language.getName }}</a></td>
                        <td>{{ language.getCode }}</td>
                        <td>{{ language.getNative }}</td>
                        {% if ADMIN.isRoot %}<td><a href="{{ MODULE_URL }}export/{{ language.getId }}"><i class="fa fa-2x fa-arrow-circle-up text-green"></i></a> &nbsp;
                        <a data-id="{{ language.getId }}" data-name="{{ language.getName }}" data-toggle="modal" data-target="#modal-import" href="#"><i class="fa fa-2x fa-arrow-circle-down text-green"></i></a></td>{% endif %}
                        {% hasperm 'nolock' 'language/edit' %}
                            <td><hasperm><a class="vs-status" data-id="{{ language.getId }}" data-status={{ language.getStatus?'true':'false' }} href="#" title="{% if language.getStatus %}{% lang global_btn_status_enable = "Trạng thái đang được bật, bấm vào đây để TẮT" %}{% else %}{% lang global_btn_status_disable = "Trạng thái đang được tắt, bấm vào đây để BẬT" %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ language.getStatus?'on':'off' }}"></i></a></td>
                        {% endperm %}
                        <td class="text-center"><a title="{% lang noedit language_view_admin_title = "Xem và chỉnh sủa ngôn ngữ Admin" %}" href="{{ MODULE_URL }}viewadmin/{{ language.getId() }}"><i class="fa fa-2x fa-bars">&nbsp;</i></a></td>
                        <td class="text-center"><a title="{% lang noedit language_view_public_title = "Xem và chỉnh sủa ngôn ngữ Public" %}" href="{{ MODULE_URL }}viewpublic/{{ language.getId() }}"><i class="text-green fa fa-2x fa-bars">&nbsp;</i></a></td>
                        {% hasperm 'nolock' 'language/edit' %}<td><hasperm><a href="{{ MODULE_URL }}edit/{{ language.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></hasperm></td>{% endperm %}
                        {% hasperm 'nolock' 'language/delete' %}<td><hasperm><a href="{{ MODULE_URL }}delete/{{ language.getId }}"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></hasperm></td>{% endperm %}
                    </tr>
                    {% endif %}
                {% endfor %}
                </tbody>
            </table>
        </div>
    </div>
</div>
