{% extends 'layout.tpl' %}
{% block header %}{% lang helper_index_header = "Quản lý hướng dẫn" %} {% endblock %}
{% block body %}
<div class="col-md-5">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang helper_current_list = "Danh sách hướng dẫn" %}</h3>
        </div>
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th>{% lang helper_title = "Tiêu đề" %}</th>
                    <th>{% lang helper_status = "Trạng thái" %}</th>
                    <th style="width: 40px">{% lang helper_edit_action = "Sửa" %}</th>
                    <th style="width: 40px">{% lang helper_delete_action = "Xoá" %}</th>
                </tr>
                {% for helper in helpers %}<tr>
                    <td>{% if helper.isRoot %}<b>{{ helper.getTitle }}</b>
                        {% else %}<i class="fa fa-angle-double-right">&nbsp;</i>{{ helper.getTitle }}{% endif %}
                    </td>
                    <td id="td-{{ helper.getId }}">{% if helper.getStatus %}<a href="javascript:setStatus({{ helper.getId }},'disable')" title="{% lang noedit global_btn_active = "Trạng thái đang bật, bấm vào đây để TẮT" %}"><i class="fa fa-2x fa-toggle-on">
                        {% else %}<a href="javascript:setStatus({{ helper.getId }},'enable')" title="{% lang noedit global_btn_disable = "Trạng thái đang tắt, bấm vào đây để BẬT" %}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a></td>
                    <td><a href="{{ MODULE_URL }}edit/{{ helper.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                    <td><a data-objact="delete" data-objname="{{ helper.getTitle }}" data-objid="{{ helper.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                    </tr>
                {% endfor %}
            </table>
        </div>
        <div class="box-footer">{% include 'partials/paging.tpl' %}</div>
    </div>
</div>
<div class="col-md-7">
    {% include 'Helper/form.tpl' %}
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/rte.tpl' %}
{% include 'partials/confirm.tpl' %}
{% include 'partials/setStatus.tpl' %}
{% endblock %}
