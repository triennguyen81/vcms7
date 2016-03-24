{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('project_header',"Dự Án") }}{% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{{ LANG.t('project_list',"Danh sách dự án") }}</h3>
            <div class="pull-right">
                <button data-toggle="modal" data-target="#frm-project" class="btn btn-default"><i class="fa fa-plus"></i></button>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <table class="table table-hover table-striped">
                <tr>
                    <th>{{ LANG.t('project_no',"No.") }}</th>
                    <th>{{ LANG.t('project_name',"Tên dự án") }}</th>
                    <th>{{ LANG.t('project_code',"Mã dự án") }}</th>
                    <th>{{ LANG.t('project_startdate',"Ngày bắt đầu") }}</th>
                    <th>{{ LANG.t('project_enddate',"Ngày kết thúc") }}</th>
                    <th style="width: 160px">{{ LANG.t('project_status',"Trạng thái") }}</th>
                    <th style="width: 80px">{{ LANG.t('project_circumstance',"Tình trạng") }}</th>
                    <th style="width: 40px">{{ LANG.t('project_edit',"Sửa") }}</th>
                    <th style="width: 40px">{{ LANG.t('project_delete',"Xoá") }}</th>
                </tr>
                {% for row in list %}
                <tr>
                    <td>{{ loop.index }}</td>
                    <td>{{ row.getName }}</td>
                    <td>{{ row.getCode }}</td>
                    <td>{{ row.getStartDate }}</td>
                    <td>{{ row.getEndDate }}</td>
                    <td>{{ LANG.t('project_status_' ~ row.getStatus) }}</td>
                    <td>{{ LANG.t('project_circumstance_' ~ row.getCircumstance) }}</td>
                    <td><a href="{{ MODULE_URL }}edit/{{ row.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                    <td><a href="javascript:confirmDelete('{{ LANG.t('project_confirm_delete',"Bạn có thật sự muốn xóa?") }}', '{{ MODULE_URL }}delete/{{ row.getId }}')"><i class="text-red fa fa-2x fa-close">&nbsp;</i></a></td>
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
{% include 'partials/setStatus.tpl' %}
{% include 'partials/daterange.picker.tpl' %}
{% endblock custom_js %}
