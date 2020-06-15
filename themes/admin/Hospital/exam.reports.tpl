{% extends 'layout.tpl' %}

{% block header %}Kết quả xét nghiệm{% endblock header %}

{% block custom_css %}
<style type="text/css">
.sticky-wrapper {
    width: 100%
}
</style>
{% endblock %}
{% block body %}
{# {% if SETTING.s(REQUEST.vs(0) ~ '_search_box', 1) %}
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-filter text-light-blue"></i>
            <h3 class="box-title">{% lang hospital_exam_report_filter = 'Bộ lọc' %}</h3>

            <div class="btn-group btn-group-xs pull-right">
                <button class="btn btn-default" data-widget="collapse"><i class="fa fa-minus"></i></button>
            </div>
        </div>
        <div class="box-body">
            {% include 'Report/search.form.tpl' %}
        </div>
    </div>
</div>
{% endif %}#}
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang hospital_exam_report_list = 'Danh sách kết quả xét nghiệm' %}</h3>
            <div class="pull-right">
                <a href="{{ MODULE_URL }}createexamreport{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" class="btn btn-primary">
                    <i class="fa fa-plus"></i> {% lang global_btn_create = 'Thêm mới' %}
                </a>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <form id="form_multi_update_reports" action="{{ MODULE_URL }}MultiUpdate{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}{{ paramsReturn is defined ? '&' ~ paramsReturn }}" method="post">
            <div id="sticker">
                <div class="col-md-12">
                    <div class="col-md-1">
                        <div class="btn-group">
                        {% if ADMIN.hasPermission(REQUEST.vs(0)~'/delete') %}
                            <button name="action_multi_delete" class="btn btn-danger btn-multi" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i></button>
                        {% endif %}
                        </div>
                    </div>
                </div>
            </div>
            <table id="treetable" class="table dataTable table-hover table-striped">
                <thead>
                    <tr>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_checklist', 1) %}
                            <th>
                                <div id="sticker" class="input-group">
                                    <input name="chkAll" id="chkAllReports" class="minimal" type="checkbox">
                                </div>
                            </th>
                        {% endif %}
                        <th>Mã bệnh nhân</th>
                        <th class="sorting"><a title="{% lang noedit hospital_exam_report_sort = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}index&sort=title{{ REQUEST.get('order') == '' ? '&order=desc' }}">{{ LANG.t(REQUEST.vs(0) ~ '_title', 'Tiêu đề') }}</a></th>
                        <th style="width: 120px">
                            <a title="{% lang noedit hospital_exam_report_sort = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}index&sort=date{{ REQUEST.get('order') == '' ? '&order=asc' }}">
                                {{ LANG.t(REQUEST.vs(0) ~ '_date', 'Ngày lấy mẫu') }}
                            </a>
                        </th>
                        {% hasperm REQUEST.vs(0)~'/changestatus' %}
                            <th style="width: 80px">
                                <hasperm>{% lang hospital_exam_report_status = 'Trạng thái' %}</hasperm>
                            </th>
                        {% endperm %}
                        <th style="width: 100px">Tác vụ</th>
                    </tr>
                </thead>
                <tbody>
                {% for report in reports %}
                    <tr>
                        <td><input name="chkId[]" class="minimal chkReport" type="checkbox" value="{{ report.getId }}"></td>
                        <td>
                            {{ report.patient.getCode }}
                            <p class="help-block">{{ report.patient.user.getEmail }}</p>
                        </td>
                        <td>{{ report.getTitle }}</td>
                        <td>{{ report.getDate|date('d/m/Y') }}</td>
                        {% hasperm REQUEST.vs(0)~'/edit' %}
                        <td><a class="vs-status" data-extend="examreport" data-id="{{ report.getId }}" data-status={{ report.getStatus?'true':'false' }} href="#" title="{% if report.getStatus %}{% lang global_btn_status_enable = 'Trạng thái đang được bật, bấm vào đây để TẮT' %}{% else %}{% lang global_btn_status_disable = 'Trạng thái đang được tắt, bấm vào đây để BẬT' %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ report.getStatus?'on':'off' }}"></i></a></td>
                        {% endperm %}
                        <td class="btn-group">
                            {% if ADMIN.hasPermission(REQUEST.vs(0)~'/edit') %}
                            <a class="btn btn-info" title="{% lang noedit hospital_exam_report_btn_edit_hint = 'Sửa nội dung bài này' %}" href="{{ MODULE_URL }}editexamreport/{{ report.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}{{ paramsReturn is defined ? '&' ~ paramsReturn }}"><i class="fa fa-edit"></i></a>
                            {% endif %}
                            {% if ADMIN.hasPermission(REQUEST.vs(0)~'/delete') %}
                            <a class="btn btn-danger" title="{% lang noedit hospital_exam_report_btn_delete_hint = 'Xoá bài này' %}" data-url="{{ MODULE_URL }}deleteexamreport/{{ report.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="fa fa-close"></i></a>
                            {% endif %}
                        </td>
                    </tr>
                {% endfor %}
                </tbody>
            </table>
            </form>
        </div><!-- .box-body -->
        <div class="box-footer">
            {% include 'partials/paging.tpl' %}
        </div>
    </div><!-- .box -->
    </div>
{% endblock %}
{% block custom_js %}
{% include 'partials/daterange.picker.tpl' %}
{% include 'partials/modal.confirm.tpl' %}
{% if SETTING.s(REQUEST.vs(0) ~ '_show_checklist', 1) %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
{% endif %}
<script>
$(document).ready(function() {
    {% if SETTING.s(REQUEST.vs(0) ~ '_show_checklist', 1) %}
        $vsAdmin.initCheckAll('#form_multi_update_reports', '#chkAllReports', '.chkReport');

        $("#sticker").sticky({topSpacing: 60, zIndex: 999});
    {% endif %}
});
</script>
{% endblock custom_js %}
