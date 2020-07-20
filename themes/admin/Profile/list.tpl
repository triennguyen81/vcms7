{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">
#alphabet-list { display: inline-block; }
#alphabet-list a { padding-right: 10px; }
.avatar { padding: 2px; background: #eee; box-shadow: 1px 1px 6px -2px #000; border: 1px solid #ccc; border-radius: 50%; }
</style>
{% endblock %}
{% block header %}{% lang profile_header = 'Hồ sơ cá nhân' %}{% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang profile_list = 'Danh sách hồ sơ' %}</h3>
            <div class="pull-right">
                <a href="{{ MODULE_URL }}create" class="btn btn-primary"><i class="fa fa-plus"></i> {% lang profile_add_button = 'Tạo hồ sơ mới' %}</a>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <div class="col-md-12">
                <div id="alphabet-list">
                {% for letter in 'A'..'Z' %}
                    <a href="{{ MODULE_URL }}all&nameprefix={{ letter }}">{{ letter }}</a>
                {% endfor %}
                </div>
                {% include 'partials/paging.tpl' %}
                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th><a title="{% lang noedit profile_sort = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}all&sort=id{{ REQUEST.get('order') == '' ? '&order=desc' }}">ID</a></th>
                            <th>{% lang profile_avatar = 'Hình' %}</th>
                            <th><a title="{% lang noedit profile_sort = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}all&sort=last_name{{ REQUEST.get('order') == '' ? '&order=desc' }}">{% lang profile_fullname = 'Họ Tên' %}</a></th>
                            <th><a title="{% lang noedit profile_sort = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}all&sort=email{{ REQUEST.get('order') == '' ? '&order=desc' }}">{% lang profile_email = 'Email' %}</a></th>
                            <th>{% lang profile_phone = 'Điện thoại' %}</th>
                            <th style="width: 80px">{% lang profile_order = 'Thứ tự' %}</th>
                            {% hasperm 'profile/edit' %}
                            <th style="width: 80px"><hasperm><a title="{% lang noedit profile_sort = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}all&sort=status{{ REQUEST.get('order') == '' ? '&order=desc' }}">{% lang global_status = 'Trạng thái' %}</a></hasperm></th>
                            {% endperm %}
                            <th style="width: 140px">{% lang global_action = 'Tác vụ' %}</th>
                        </tr>
                        <tr>
                            <form action="{{ MODULE_URL }}search" method="post">
                            <th></th>
                            <th></th>
                            <th><input name="name" type="text" class="form-control" /></th>
                            <th><input name="email" type="text" class="form-control" /></th>
                            <th><input name="phone" type="text" class="form-control" /></th>
                            {% hasperm 'profile/edit' %}<th></th>{% endperm %}
                            <th><button type="sumit" class="btn btn-info"><i class="fa fa-search"></i></button></th>
                            </form>
                        </tr>
                    </thead>
                    <tbody>
                    {% for row in profiles %}
                        <tr>
                            <td>{{ row.id }}</td>
                            <td><img class="avatar" src="{{ FILE.getFeatured(row).getThumbURL(60,60) }}"></td>
                            <td>
                                {{ row.fullname }}
                                <a href="{{ row.getItemSlug }}" target="_blank" title="{% lang profile_view_public = 'Xem trang public' %}"><i class="fa fa-external-link"></i></a>
                            </td>
                            <td>{{ row.getEmail }}</td>
                            <td>{{ row.getPhone }}</td>
                            <td>
                                <input tabindex="{{ loop.index}}" name="chkOrder[]" type="text" class="form-control" value="{{ row.getOrder }}" />
                                <input name="hdId[]" type="hidden" class="form-control" value="{{ row.getId }}" />
                            </td>
                            {% hasperm 'profile/edit' %}
                            <td>
                                <hasperm>
                                    <a class="vs-status" data-id="{{ row.getId }}" data-status={{ row.getStatus?'true':'false' }} href="#" title="{% if row.getStatus %}{% lang global_btn_status_enable = 'Trạng thái đang được bật, bấm vào đây để TẮT' %}{% else %}{% lang global_btn_status_disable = 'Trạng thái đang được tắt, bấm vào đây để BẬT' %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ row.getStatus?'on':'off' }}"></i></a>
                                </hasperm>
                            </td>
                            {% endperm %}
                            <td class="btn-group">
                                {% hasperm 'admin/edit' %}
                                <a class="btn btn-info" href="{{ MODULE_URL }}edit/{{ row.getId }}"><i class="fa fa-edit"></i></a>
                                {% endperm %}
                                {% hasperm 'admin/delete' %}
                                {% if ADMIN.getId != row.getId or ADMIN.isRoot %}
                                <a class="btn btn-danger" data-url="{{ MODULE_URL }}delete/{{ row.getId }}" data-title="{{ row.getFirstName }} {{ row.getLastName }}" data-toggle="modal" data-target="#modal-confirm" href="#">
                                    <i class="fa fa-close"></i>
                                </a>
                                {% endif %}
                                {% endperm %}
                            </td>
                        </tr>
                    {% endfor %}
                    </tbody>
                </table>
                {% include 'partials/paging.tpl' %}
            </div>
        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
</div>
{% endblock body %}
{% block custom_js %}
{% include 'partials/modal.confirm.tpl' %}
{% endblock custom_js %}
