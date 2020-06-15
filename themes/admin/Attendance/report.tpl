{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css">
{% endblock %}
{% block header %}Tổng kết{% endblock %}
{% block body %}
<form id="frm-attendance-report" action="{{ MODULE_URL }}report" method="post">
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang admin_list = 'Danh sách Quản trị viên' %}</h3>
            {% include 'partials/paging.tpl' %}
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <div class="col-md-2 form-group">
                <label>Chọn tháng</label>
                <div class="input-group">
                    <div class="input-group-addon">
                         <i class="fa fa-calendar"></i>
                    </div>
                   <input name="month" id="attendance-report-month" class="form-control" type="text" placeholder="Tháng này" />
                </div>
            </div>
            {% hasperm 'attendance/manage' %}
            <div class="col-md-3 form-group">
                <label>Người dùng</label>
                <div class="input-group">
                    <div class="input-group-addon">
                         <i class="fa fa-user"></i>
                    </div>
                   <select name="user_id" class="select-user form-control">
                       <option>Tất cả</option>
                   </select>
                </div>
            </div>
            {% endperm %}
            <div class="col-md-2 form-group">
                <label>&nbsp;</label><br/>
                <button class="btn btn-info"><i class="fa fa-search"></i> Tạo báo cáo</button>
            </div>
            <div class="col-md-12">
                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <!-- <th>{% lang admin_avatar = 'Hình' %}</th> -->
                            <th>Nhân sự</th>
                            <th>Tháng</th>
                            <th>Giờ</th>
                            <th>{% lang attendance_status = 'Trạng thái' %}</th>
                            <th>{% lang attendance_action = 'Tác vụ' %}
                        </tr>
                    </thead>
                    <tbody>
                    {% for row in reports %}
                        <tr>
                            <td>{{ row.id }}</td>
                            {# <td>{{ adminImgs[row.getId].getImageThumbUrl(100,100) }}</td> #}
                            <td>{{ row.user.getFullname }}</td>
                            <td>{{ row.getMonth|date('m-Y') }}</td>
                            <td><a href="{{ MODULE_URL }}all&start_date={{ row.startDate.format('Y-m-d') }}&end_date={{ row.endDate.format('Y-m-d') }}&user_id={{ row.user.getId }}">
                            {{ row.getWorkHours }} / {{ row.getBaseHours }}</a></td>
                            <td>{% if row.getStatus %}<span class="label label-success">Hợp lệ</span>{% else %}<span class="label label-warning">Chờ duyệt</span>{% endif %}</td>
                            <td>

                            </td>
                        </tr>
                    {% endfor %}
                    </tbody>
                    <tfoot>
                        <td colspan="8">{% include 'partials/paging.tpl' %}</td>
                    </tfoot>
                </table>
            </div>
        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
</div>
</form>
<div id="attendance-view-panel" style="display: none;">
    <p><strong>Check in:</strong> <span id="attendance-checkin-note"></span></p>
    <p><strong>Check out:</strong> <span id="attendance-checkout-note"></span></p>
</div>
{% endblock body %}
{% block custom_js %}
{% include 'partials/modal.confirm.tpl' %}
{% include 'Attendance/report.js.tpl' %}
{% endblock custom_js %}
