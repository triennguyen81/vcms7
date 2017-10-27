{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t(REQUEST.vs(0) ~ '_index_header',"Quản lý thông tin liên Hệ") }} {% endblock %}
{% block body %}
<div class="col-md-12">
    <form id="form_multi_update_bookings" action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box box-info">
        <div class="box-header with-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{{ LANG.t(REQUEST.vs(0) ~ '_title_header',"Danh sách thông tin liên hệ") }}</h3>
        </div><!-- .box-header -->
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th style="width: 20px">
                        <input id="chkAllBooking" name="chkAll" class="minimal" type="checkbox">
                    </th>
                    <th>{% lang global_name = 'Tên' %}</th>
                    <th>{% lang global_phone = 'Số điện thoại' %}</th>
                    <th>{% lang global_email = 'Email' %}</th>
                    <th>{% lang global_status = 'Trạng thái' %}</th>
                    <th>{% lang booking_time = 'Thời gian' %}</th>
                    <th>{% lang global_view = 'Xem' %}</th>
                    <th style="width: 40px">{% lang global_delete = "Xoá" %}</th>
                </tr>
                {% for item in items %}
                    <tr>
                        <td>
                            <input name="chkId[]" class="minimal chkBooking" type="checkbox" value="{{ item.getId }}">
                        </td>
                        <td>{{ item.getName }}</td>
                        <td>{{ item.getPhone }}</td>
                        <td>{{ item.getEmail }}</td>
                        <td>
                           {% if item.getView == 1 %}
                                <span style="color: red">{% lang booking_receive_status = "Mới nhận" %}</span>
                           {% endif %}
                           {% if item.getView == 2 %}
                                <span style="color: blue">{% lang booking_viewed = "Đã xem" %}</span>
                           {% endif %}
                           {% if item.getView == 3 %}
                                <span style="color: green">{% lang booking_replyed = "Đã trả lời" %}</span>
                           {% endif %}
                        </td>
                        <td>
                            {{ item.getTime|date('d/m/Y H:i') }}
                        </td>
                        <td>
                            <a href="{{ MODULE_URL }}view/{{ item.getId }}"><i class="fa fa-eye"></i></a>
                        </td>
                        <td>
                            <a data-url="{{ MODULE_URL }}delete/{{ item.getId }}" data-title="{{ item.getName }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a>
                        </td>
                    </tr>
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = "Xóa hết các mục đã chọn" %}">
                <i class="fa fa-remove"></i> {% lang global_delete = "Xóa" %}
            </button>
            {% include 'partials/paging.tpl' %}
        </div><!-- .box-footer -->
    </div><!-- .box -->
    </form>
</div>
{% include 'Booking/view.tpl' %}
{% endblock %}
{% block custom_js %}
{% include 'partials/rte.tpl' %}
{% include 'partials/confirm.tpl' %}
<script type="text/javascript">
$vsAdmin.initCheckAll('#form_multi_update_bookings', '#chkAllBooking', '.chkBooking');
</script>
{% if view %}
<script type="text/javascript">
$('#frm-project').modal('show');
</script>
{% endif %}
<script type="text/javascript">
    $( "#edit_info" ).click(function() {
       $('#frm-booking').modal('show');
    });
</script>
{% endblock custom_js %}
