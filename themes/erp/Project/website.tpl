{% extends 'layout.tpl' %}
{% block header %}{% lang project_website_index_header = "Quản lý website" %} {% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang project_website_current_list = "Danh sách Website" %}</h3>
            <div class="pull-right">
                <a href="{{ MODULE_URL }}addwebsite" class="btn btn-default"><i class="fa fa-plus"></i></a>
            </div>
        </div>
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th>{% lang project_website_name = "Tên website" %}</th>
                    <th>{% lang project_website_home = "Homepage" %}</th>
                    <th>{% lang project_website_launch = "Ngày hoạt động" %}</th>
                    <th>{% lang project_website_domainage = "Tuổi đời domain" %}</th>
                    <th style="width: 40px">{% lang project_edit_action = "Sửa" %}</th>
                    <th style="width: 40px">{% lang project_delete_action = "Xoá" %}</th>
                </tr>
                {% for row in list %}
                <tr>
                    <td>{{ row.getName }}</td>
                    <td><a target="_blank" title="{% lang noedit project_website_view = "Xem website" %}: {{ row.getName }}" href="http://{{ row.getHomepage }}"><i class="fa fa-external-link"></i></a> {{ row.getHomepage }}</td>
                    <td>{{ row.getLaunchedDate }}</td>
                    <td>{{ row.getDomainAge }}</td>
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
