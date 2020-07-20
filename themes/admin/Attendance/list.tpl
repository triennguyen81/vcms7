{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-daterangepicker/daterangepicker.css">
<style type="text/css">
#attendance-view-panel { width: 250px; position: absolute; background: #fff; padding: 10px; z-index: 10; box-shadow: 3px 3px 5px 0px; border-radius: 3px; }
</style>
{% endblock %}
{% block header %}{% lang attendance_header = 'Danh sách người dùng đăng nhập' %}{% endblock %}
{% block body %}
<form id="frm-attendance" action="{{ MODULE_URL }}all" method="post">
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang admin_list = 'Danh sách Quản trị viên' %}</h3>
            {% include 'partials/paging.tpl' %}
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <div class="col-md-4 form-group">
                <label>Chọn ngày</label>
                <div class="input-group">
                    <div class="input-group-addon">
                         <i class="fa fa-calendar"></i>
                    </div>
                   <input name="date" id="attendance-view-date" class="form-control" type="text" placeholder="{% lang noedit attendance_date_today = 'Hôm nay' %}" />
                </div>
            </div>
            {% hasperm 'attendance/manage' %}
            <div class="col-md-3 form-group">
                <label>Người dùng</label>
                <div class="input-group">
                    <div class="input-group-addon">
                         <i class="fa fa-user"></i>
                    </div>
                   <select data-placeholder="{% lang noedit attendance_search_user = 'Nhập vào tên, email người dùng' %}" name="user_id" class="select-user form-control">
                       <option></option>
                       {% if user is not empty %}
                       <option value="{{ user.getId }}" selected>{{ user.getFullname }}</option>
                       {% endif %}
                   </select>
                </div>
            </div>
            {% endperm %}
            <div class="col-md-3 form-group">
                <label for="attendance-view-status">Trạng thái</label>
                <select name="status" id="attendance-view-status" class="vs-select form-control">
                    <option value="-1"{{ REQUEST.get('status') is null?' selected' }}>Tất cả</option>
                    <option value="1"{{ REQUEST.get('status') == 1?' selected' }}>Hợp lệ</option>
                    <option value="0"{{ REQUEST.get('status') is same as('0')?' selected' }}>Chờ duyệt</option>
                </select>
            </div>
            <div class="col-md-2 form-group">
                <label>&nbsp;</label><br/>
                <button class="btn btn-info"><i class="fa fa-search"></i> Lọc</button>
            </div>
            <div class="col-md-12">
                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <!-- <th>{% lang admin_avatar = 'Hình' %}</th> -->
                            <th>{% lang admin_lastname = 'Họ' %}</th>
                            <th>{% lang admin_firstname = 'Tên' %}</th>
                            <th>{% lang attendance_check_in = 'Check in' %}</th>
                            <th>{% lang attendance_check_out = 'Check out ' %}</th>
                            <th>Giờ</th>
                            <th>{% lang attendance_status = 'Trạng thái' %}</th>
                            <th>{% lang attendance_action = 'Tác vụ' %}
                        </tr>
                    </thead>
                    <tbody>
                    {% set startNumber = max(0, REQUEST.get('page')-1)*15 %}
                    {% for row in attendances %}
                        <tr>
                            <td>{{ startNumber+loop.index }}<p class="help-block">#{{ row.id }}</p></td>
                            {# <td>{{ adminImgs[row.getId].getImageThumbUrl(100,100) }}</td> #}
                            <td>{{ row.user.getLastName }}</td>
                            <td>{{ row.user.getFirstName }}</td>
                            <td>{{ row.getStartTime|date('d/m/Y H:i:s') }}
                                <p class="help-block">{{ row.getCheckinIp }}<br />{{ row.getCheckinLanIp }}</p>
                            </td>
                            <td>{{ row.getEndTime is empty?'':row.getEndTime|date('d/m/Y H:i:s') }}
                                <p class="help-block">{{ row.getCheckoutIp }}<br />{{ row.getCheckoutLanIp }}</p>
                            </td>
                            <td>{{ row.getDuration.format('%Hh%I') }}</td>
                            <td>{% if row.getStatus %}<span class="label label-success">Hợp lệ</span>{% else %}<span class="label label-warning">Chờ duyệt</span>{% endif %}</td>
                            <td class="btn-group">
                                {% hasperm 'attendance/changestatus' %}
                                {% if row.getStatus %}<a class="btn btn-info" title="{% lang attendance_btn_unapprove_title = 'Chuyển sang chế độ chờ duyệt' %}" href="{{ MODULE_URL }}changestatus/{{ row.getId }}"><i class="fa fa-refresh"></i></a>
                                {% else %}<a class="attendance-view btn btn-info" data-checkin-note="{{ row.getCheckinNote }}" data-checkout-note="{{ row.getCheckoutNote }}" title="{% lang attendance_btn_approve_title = 'Duyệt đăng nhập này' %}" href="{{ MODULE_URL }}changestatus/{{ row.getId }}"><i class="fa fa-check"></i></a>{% endif %}
                                {% endperm %}
                                {% hasperm 'attendance/delete' %}
                                <a class="btn btn-danger" data-url="{{ MODULE_URL }}delete/{{ row.getId }}" data-title="{{ row.getFirstName }} {{ row.getLastName }}" data-toggle="modal" data-target="#modal-confirm" href="#">
                                    <i class="fa fa-close"></i>
                                </a>
                                {% endperm %}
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
{% include 'Attendance/list.js.tpl' %}
{% endblock custom_js %}
