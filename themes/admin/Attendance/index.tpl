{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}assets/css/erp.css">
{% endblock %}
{% block header %}{% lang attendance_index_header = 'Check in/Check out' %}{% endblock %}
{% block body %}
<div class="col-lg-12" style="max-width: 400px;">
    <div class="box box-info">
        <!-- /.box-header -->
        <div class="box-body">
            <form id="frm-attend" action="{{ MODULE_URL }}attend" method="post">
                <div id="attend-panel" class="col-md-12 text-center">
                    {% include 'Attendance/panel.tpl' %}
                </div>
            </form>
        </div><!-- .box-body -->
        {% if not attendanceHandler.isInternalAttend %}
        <div class="box-footer">
            <p class="help-block"><b>* <u>Lưu ý:</u></b> Trong trường hợp bạn điểm danh tại nơi không thuộc địa điểm cho phép của công ty, vui lòng nhập vào lý do để được xét duyệt.</p>
        </div>
        {% endif %}
    </div><!-- .box -->
</div>
{% endblock %}
{% block custom_js %}
{% include 'Attendance/attend.js.tpl' %}
{% endblock custom_js %}
