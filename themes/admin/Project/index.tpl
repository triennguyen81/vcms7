{% extends 'layout.tpl' %}
{% block header %}{% lang project_header = "Dự Án" %}{% endblock %}
{% block custom_css %}
<style type="text/css">
.select2 { width: 100% !important; }
</style>
{% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang project_list = "Danh sách dự án" %}</h3>
            <div class="pull-right">
                <button data-toggle="modal" data-target="#frm-project" class="btn btn-default"><i class="fa fa-plus"></i></button>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <table class="table table-hover table-striped">
                <tr>
                    <th>{% lang project_no = "No." %}</th>
                    <th>{% lang project_name = "Tên dự án" %}</th>
                    <th>{% lang project_code = "Mã dự án" %}</th>
                    <th>{% lang project_startdate = "Ngày bắt đầu" %}</th>
                    <th>{% lang project_enddate = "Ngày kết thúc" %}</th>
                    <th style="width: 160px">{% lang project_status = "Trạng thái" %}</th>
                    <th style="width: 80px">{% lang project_circumstance = "Tình trạng" %}</th>
                    <th style="width: 40px">{% lang project_edit = "Sửa" %}</th>
                    <th style="width: 40px">{% lang project_delete = "Xoá" %}</th>
                </tr>
                {% for row in list %}
                <tr>
                    <td>{{ loop.index }}</td>
                    <td>{{ row.getName }}</td>
                    <td>{{ row.getCode }}</td>
                    <td>{{ row.getStartDate }}</td>
                    <td>{{ row.getEndDate }}</td>
                    <td>{{ status[row.getStatus] }}</td>
                    <td>{{ circumstance[row.getCircumstance] }}</td>
                    <td><a href="{{ MODULE_URL }}edit/{{ row.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                    <td><a data-objact="delete" data-objname="{{ row.getName }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa fa-2x fa-close">&nbsp;</i></a></td>
                </tr>
                {% endfor %}
            </table>
        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
</div>
{% include 'Project/form.tpl' %}
{% endblock %}
{% block custom_js %}
{% if edit or error %}
<script type="text/javascript">
$('#frm-project').modal('show');
</script>
{% endif %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/confirm.tpl' %}
{% include 'partials/daterange.picker.tpl' %}
{% endblock custom_js %}
