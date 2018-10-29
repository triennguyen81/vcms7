{% extends 'layout.tpl' %}
{% block header %}{% lang hospital_booking_index_header = 'Đặt lịch khám' %}{% endblock %}
{% block body %}
<div class="col-md-12">
    <form id="form_multi_update_contacts" action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box box-info">
        <div class="box-header with-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang hospital_booking_header_title = 'Danh sách đặt lịch khám' %}</h3>
        </div><!-- .box-header -->
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th style="width: 20px">
                        <input id="chkAllContact" name="chkAll" class="minimal" type="checkbox">
                    </th>
                    <th>{% lang global_name = 'Tên' %}</th>
                    <th>{% lang global_phone = 'Số điện thoại' %}</th>
                    <th>{% lang global_email = 'Email' %}</th>
                    <th>{% lang contact_status = 'Trạng thái' %}</th>
                    <th>{% lang contact_time = 'Thời gian' %}</th>
                    <th>{% lang global_action = 'Tác vụ' %}</th>
                </tr>
                {% for item in bookings %}
                    <tr>
                        <td>
                            <input name="chkId[]" class="minimal chkContact" type="checkbox" value="{{ item.getId }}">
                        </td>
                        <td>{% if item.getStatus == constant('VSBookingStatus::NOT_VIEWED') %}<b>{{ item.getName }}</b>{% else %}{{ item.getName }}{% endif %}</td>
                        <td>{{ item.getPhone }}</td>
                        <td>{{ item.getEmail }}</td>
                        <td>
                           {% if item.getView == 1 %}
                                <span style="color: red">{% lang contact_receive_status = 'Mới nhận' %}</span>
                           {% endif %}
                           {% if item.getView == 2 %}
                                <span style="color: blue">{% lang contact_viewed = 'Đã xem' %}</span>
                           {% endif %}
                           {% if item.getView == 3 %}
                                <span style="color: green">{% lang contact_replyed = 'Đã trả lời' %}</span>
                           {% endif %}
                        </td>
                        <td>
                            <span title="Ngày đặt khám">{{ item.getTime|date('d/m/Y') }}</span>
                            <p class="help-block" title="Thời gian book">{{ item.getCreatedAt|date('d/m/Y H:i:s') }}</p>
                        </td>
                        <td class="btn-group">
                            <a title="Xem chi tiết" class="btn btn-info"  data-toggle="lightbox" data-remote="{{ MODULE_URL }}viewbooking/{{ item.getId }}" data-title="{% lang hospital_booking = 'Thông tin đặt lịch' %} #{{ item.getId }}" data-width="1000"><i class="fa fa-list-alt"></i></a>
                            <a title="Xóa" class="btn btn-danger" data-url="{{ MODULE_URL }}deletebooking/{{ item.getId }}" data-title="{{ item.getName }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="fa fa-close"></i></a>
                        </td>
                    </tr>
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}">
                <i class="fa fa-remove"></i> {% lang global_delete = 'Xóa' %}
            </button>
            {% include 'partials/paging.tpl' %}
        </div><!-- .box-footer -->
    </div><!-- .box -->
    </form>
</div>
{% include 'Contact/view.tpl' %}
{% include 'Contact/form.tpl' %}
{% endblock %}
{% block custom_js %}

{% include 'partials/confirm.tpl' %}
<script>
$vsAdmin.initCheckAll('#form_multi_update_contacts', '#chkAllContact', '.chkContact');
$('body').on('submit', '#frm-booking-reply', function($e){
    $e.preventDefault();
    $vsAdmin.post($(this).attr('action'), {
        data: $(this).serialize(),
        success: function($response) {
            $vsAdmin.hideMessage();
            $vsAdmin.showSuccess($response.message);
        },
        fail: function($response) {
            $vsAdmin.hideMessage();
            $vsAdmin.showError($response.message);
        }
    });
});
</script>
<script>
    $( "#edit_info" ).click(function() {
       $('#frm-contact').modal('show');
    });
</script>
{% endblock custom_js %}
