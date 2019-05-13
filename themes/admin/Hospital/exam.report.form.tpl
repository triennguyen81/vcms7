{% extends 'layout.tpl' %}
{% block header %}Kết quả xét nghiệm{% endblock %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/timepicker/bootstrap-timepicker.min.css">
{% endblock custom_css %}
{% block body %}
<div class="col-md-12">
    <!-- Default box -->
    <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}saveexamreport/{{ report.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}{{ paramsReturn is defined ? '&' ~ paramsReturn }}" method="post" enctype="multipart/form-data">
    <div class="box">
        <div class="box-header with-border">
            {% if not report.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not report.getId %}{% lang hospital_exam_report_create_title = 'Tạo kết quả mới' %}
                {% else %}{% lang hospital_exam_report_edit_title = 'Chỉnh sửa kết quả: ' %} <b>{{ report.getTitle }}</b>{% endif %}
            </h3>
            <div id="sticker" class="pull-right">
                <div class="pull-right btn-group">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                    {% hasperm REQUEST.vs(0)~'/all' %}<button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL }}examreport'"><i class="fa fa-reply"></i> {% lang global_cancel = 'Bỏ qua' %}</button>{% endperm %}
                </div>
            </div>
        </div><!-- .box-header -->
        <div class="box-body">
            <div class="form-group col-md-4">
                <label for="title">{{ LANG.t(REQUEST.vs(0) ~ '_title', 'Tiêu đề') }} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                <input type="text" class="form-control" id="title" name="title" placeholder="{% lang hospital_exam_report_title_placeholder = 'Nhập vào tên xét nghiệm' %}" value="{{ report.getTitle }}">
            </div>
            <div class="form-group col-md-4">
                <label for="keyword">{% lang hospital_exam_report_date = 'Ngày lấy mẫu' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                <div class="input-group">
                    <div class="input-group-addon">
                        <i class="fa fa-calendar"></i>
                    </div>
                    <input autocomplete="off" value="{{ report.getDate|date('d/m/Y') }}" type="text" name="date" class="date-picker form-control" placeholder="{{ SETTING.s('datetime_date_format',"dd/mm/yyyy") }}" />
                </div>
            </div>
            <div class="form-group col-md-4">
                <label>{% lang hospital_exam_report_status = 'Trạng thái' %}</label>
                <div class="checkbox">
                    <input type="radio" id="status" name="status" class="minimal" value="0" {% if report.getStatus == 0 %} checked {% endif %}> {% lang hospital_exam_report_hide = 'Ẩn' %}
                    <br/>
                    <input type="radio" id="status" name="status" class="minimal" value="1" {% if not data or report.getStatus == 1 %} checked {% endif %}> {% lang hospital_exam_report_active = 'Kích hoạt' %}
                </div>
            </div>
            <div class="form-group col-md-4">
                <label for="user-id">{% lang hospital_exam_report_patient_account = 'Tài khoản bệnh nhân' %}</label>
                <select name="user_id" class="form-control exam-report-user" data-placeholder="{% lang hospital_exam_report_choose_user = 'Nhập mã bệnh nhân, tên, email' %}">
                    <option></option>
                </select>
                <p class="help-block">Tìm tài khoản bệnh nhân đã đăng ký, hoặc nhập vào <b>Mã bệnh nhân</b> và <b>Email</b> ở hai ô sau.</p>
            </div>
            <div class="form-group col-md-4">
                <label for="patient-code">{% lang hospital_exam_report_patient_code = 'Mã bệnh nhân' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                <input type="text" class="form-control" data-max-length="70" id="patient-code" name="patient_code" value="{{ patient.getCode }}"/>
            </div>
            <div class="form-group col-md-4">
                <label for="email">{% lang hospital_exam_report_email = 'Email' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                <input type="text" class="form-control" id="email" name="patient_email" value="{{ user.getEmail }}" />
                <p class="help-block">Email dùng để nhận thông báo của bệnh nhân</p>
            </div>
            <div class="form-group col-md-12">
                {% fileinput 'hospital_exam_report' = report.getId group = 'document' responsive = true %}
            </div>
        </div><!-- /.box-body -->
    </div><!-- /.box -->
    </form>
</div>
{% endblock body %}
{% block custom_js %}
{% include 'File/Input/container.js.tpl' %}
{% include 'Hospital/exam.report.form.js.tpl' %}
{% include 'partials/date.picker.tpl' %}
{% endblock %}
