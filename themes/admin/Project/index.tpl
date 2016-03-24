{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('project_header',"Dự Án") }}{% endblock %}
{% block body %}
<div class="col-md-4">
    <!-- Default box -->
    <div class="box">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not edit %}{{ LANG.t('project_create_title',"Tạo Dự Án Mới") }}
                {% else %}{{ LANG.t('project_edit_title',"Chỉnh Sửa Dự Án") }}{% endif %}
            </h3>
        </div>
        <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}{% if not edit %}index{%else%}edit{% endif %}" method="post">
            <div class="box-body">
                <div class="form-group">
                    <label for="projects_name">{{ LANG.t('project_name','Tên dự án') }} <small class="label bg-red">{{ LANG.t('project_required', 'Bắt buộc') }}</small></label>
                    <input type="text" class="form-control" id="projects_name" name="projects_name" placeholder="{{ LANG.t('project_name_placeholder',"Nhập vào tên dự án") }}" value="{{ data.getName }}">
                </div>
                <div class="form-group">
                    <label for="projects_code">{{ LANG.t('project_code','Mã dự án') }} <small class="label bg-red">{{ LANG.t('project_required', 'Bắt buộc') }}</small></label>
                    <input value="{{ data.getCode }}" type="text" class="form-control" id="projects_code" name="projects_code" placeholder="{{ LANG.t('project_code_placeholder',"Nhập vào mã dự án") }}">
                </div>
                <div class="form-group">
                    <div class="row" id="datepicker">
                        <div class="col-md-6">
                            <label>{{ LANG.t('project_startdate',"Ngày bắt đầu") }}</label>
                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                                <input type="text" name="projects_start_date" class="datepicker form-control" data-date-format='{{ SETTING.s('datetime_forminput_format',"dd/mm/yyyy") }}' placeholder="{{ SETTING.s('datetime_forminput_format',"dd/mm/yyyy") }}" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label>{{ LANG.t('project_enddate',"Ngày kết thúc") }}</label>
                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                                <input type="text" name="projects_end_date" class="datepicker form-control" data-date-format='{{ SETTING.s('datetime_forminput_format',"dd/mm/yyyy") }}' placeholder="{{ SETTING.s('datetime_forminput_format',"dd/mm/yyyy") }}" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="projects_parent_id">{{ LANG.t('project_parent','Dự án cha') }}<small class="label bg-red"></small></label>
                    <select class="form-control select2" name="projects_parent_id">
                    </select>
                </div>
                <div class="form-group">
                    <label for="projects_categories">{{ LANG.t('project_categories','Lĩnh vực') }} <small class="label bg-red"></small></label>
                    {% set catprefix = 'projects_' %}
                    {% include 'Category/checklist.tpl' %}
                </div>
                <div class="form-group">
                    <label>{{ LANG.t('project_status',"Trạng thái") }}</label>
                    <div class="row">
                        {% for key, label in status %}
                        <div class="col-md-6">
                            <div class="radio">
                                <label>
                                    <input type="radio" name="projects_status" value="{{ key }}"{{ data.getStatus == key ? 'checked="checked"' }} /> {{ label }}
                                </label>
                            </div>
                        </div>
                        {% endfor %}
                    </div>
                </div>
                <div class="form-group">
                    <label>{{ LANG.t('project_circumstance',"Tình trạng") }}</label>
                    <div class="row">
                        {% for key, label in circumstance %}
                        <div class="col-md-6">
                            <div class="radio">
                                <label>
                                    <input type="radio" name="projects_circumstance" value="{{ key }}"{{ data.getStatus == key ? 'checked="checked"' }} /> {{ label }}
                                </label>
                            </div>
                        </div>
                        {% endfor %}
                    </div>
                </div>
            </div>
            <!-- /.box-body -->
            <div class="box-footer">
                <button type="submit" class="btn btn-primary">{{ LANG.t('project_save','Lưu') }}</button>
                <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL }}'">{{ LANG.t('project_cancel',"Bỏ qua") }}</button>
            </div>
            <!-- /.box-footer-->
        </form>
    </div>
    <!-- /.box -->
</div>
<div class="col-md-8">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{{ LANG.t('project_list',"Danh sách dự án") }}</h3>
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
                    <th style="width: 80px">{{ LANG.t('project_status',"Trạng thái") }}</th>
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
{% endblock %}
{% block custom_js %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/daterange.picker.tpl' %}
{% endblock custom_js %}
