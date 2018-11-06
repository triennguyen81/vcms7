{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css">
<style>
.timer { padding: 15px 0; }
#timer { font-size: 18px; font-weight: bold; }

</style>
{% endblock %}
{% block header %}{% lang attendance_index_header = 'Check in/Check out' %}{% endblock %}
{% block body %}
<div class="col-lg-4">
    <div class="box box-info">
        <!-- /.box-header -->
        <div class="box-body">
            <div id="attend-validate-panel" class="col-md-12 text-center text-info">
                <h3>Hệ thống đang xác thực...</h3>
                <p class="help-block">Vui lòng chờ trong giây lát. Bạn có thể <a href="{{ MODULE_URL}}">refresh lại trang</a> nếu chờ quá lâu.</p>
            </div>
            <form id="frm-attend" action="{{ MODULE_URL }}attend" method="post">
                <div id="attend-panel" class="col-md-12 text-center" style="display: none">
                    {% include 'Attendance/panel.tpl' %}
                </div>
            </form>
        </div><!-- .box-body -->
        <div id="attend-footer-note" class="box-footer" style="display: none">
            <p class="help-block"><b>* <u>Lưu ý:</u></b> Trong trường hợp bạn điểm danh tại nơi không thuộc địa điểm cho phép của công ty, vui lòng nhập vào lý do để được xét duyệt.</p>
        </div>
    </div><!-- .box -->
</div>
<div class="col-lg-8">
    {% include 'Attendance/additional.tpl' %}
</div>
{% endblock %}
{% block custom_js %}
{% include 'Attendance/attend.js.tpl' %}
{% include 'Attendance/additional.js.tpl' %}
{% endblock custom_js %}
