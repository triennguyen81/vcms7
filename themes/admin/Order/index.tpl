{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">
.user-info dt, .user-info dd {
    float: left;
}
.user-info dt {
    width: 80px;
    font-weight: normal;
    font-style:italic;
    clear: both;
}
</style>
{% endblock %}
{% block header %}{% lang order_index_header = "Quản lý đơn hàng" %} {% endblock %}
{% block body %}
<div class="col-md-12">
    <form id="form_multi_update_orders" action="{{ MODULE_URL }}MultiUpdate" method="post">
        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">{% lang order_list_title = "Danh sách đơn hàng" %}</h3>
                <div class="pull-right">
                    <label>Thời gian</label>
                    
                </div>
            </div>
            <div class="box-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th><a title="{% lang order_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}index&sort=id{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                    #</a></th>
                                <th>{% lang order_code = "Mã đơn hàng" %}</th>
                                <th style="width: 300px;">{% lang order_user = "Người đặt" %}</th>
                                <th>{% lang order_address = "Địa chỉ" %}</th>
                                <td>{% lang order_total = "Tổng cộng" %}</th>
                                <th>
                                    <a title="{% lang order_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}index&sort=created_at{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                        {% lang order_date = "Ngày đặt hàng" %}
                                    </a>
                                </th>
                                <th style="width: 150px;">
                                    <a title="{% lang order_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}index&sort=status{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                        {% lang global_status = "Trạng thái" %}
                                    </a>
                                </th>
                                <th>{% lang order_action = "Tác vụ" %}</th>
                            </tr>
                        </thead>
                        <tbody>
                            {% set orderStatuses = constant("VSOrderStatus::STATUS") %}
                            {% for orderId,order in orders %}
                            <tr>
                                <td>{{ order.getId }}</td>
                                <td>{{ order.getCode }}</td>
                                <td><dl class="user-info">
                                        <dt>{% lang order_user_name = "Tên" %}</dt><dd>: {{ order.getName }}</dd>
                                        <dt>Email</dt><dd>: {{ order.getEmail }}</dd>
                                        <dt>{% lang order_phone = "Điện thoại" %}</dt><dd>: {{ order.getPhone }}</dd>
                                    </dl>
                                </td>
                                <td>{{ order.getAddress }}</td>
                                <td style="text-align: right;">{{ order.getTotal|number_format }} đ</td>
                                <td>{{ order.getCreatedAt|date('d/m/Y') }}</td>
                                <td>
                                    <select data-id="{{ order.getId }}" class="order-status form-control">
                                        {% for value,status in orderStatuses %}
                                        <option value="{{ value }}"{% if order.getStatus == value %} selected{% endif %}{% if value < constant('VSOrderStatus::DELIVERY') or order.getStatus == constant('VSOrderStatus::CHECKING_OUT') %} disabled{% endif %}>{{ LANG.t('order_status_'~value,status) }}</option>
                                        {% endfor %}
                                    </select>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-warning" title="{% lang order_view_detail = "Xem chi tiết đơn hàng" %}" data-toggle="lightbox" data-remote="{{ MODULE_URL }}detail/{{ order.getId }}" data-title="{% lang order_title = "Đơn đặt hàng" %} #{{ order.getCode }}" data-width="1000">
                                        <i class="fa fa-shopping-cart"></i>
                                    </button>
                                    {% if order.getStatus==constant("VSOrderStatus::PENDING_UNPAID") %}
                                    <button type="button" class="btn btn-info" title="{% lang order_query = "Quá trình thanh toán chưa hoàn tất, bạn cần kiểm tra lại tình trạng từ cổng thanh toán" %}">
                                        <i class="fa fa-exclamation"></i>
                                    </button>
                                    {% endif %}
                                    {% if ADMIN.isRoot %}
                                    <button type="button" class="btn btn-danger" title="{% lang order_btn_delete_hint = "Xoá bài đơn hàng này" %}" data-objact="delete" data-objname="{% lang noedit order_of = "Đơn hàng của" %} [{{ order.getName }}]" data-objid="{{ order.getId }}" data-toggle="modal" data-target="#modal-confirm"><i class="fa fa-close"></i></button>
                                    {% endif %}
                                </td>
                            </tr>
                            {% endfor %}
                        </tbody>
                    </table>
                </div><!-- .table-responsive -->
            </div><!-- .box-body -->
            <div class="box-footer">
                {% include 'partials/paging.tpl' %}
            </div><!-- .box-footer -->
        </div>
    </form>
</div>

{% endblock %}

{% block custom_js %}
{% include 'partials/confirm.tpl' %}
<script src="{{ VENDOR_THEME_URL }}x-editable/dist/bootstrap3-editable/js/bootstrap-editable.min.js"></script>
<script type="text/javascript">
$('.order-status').change(function(){
    var url = "{{ MODULE_URL }}updatestatus";
    var status = $(this).val();
    $.post(url,{ orderId: $(this).data('id'), value: $(this).val() })
    .done(function(data){
        if(data.status == true) {
            notie.alert(1,data.message, 3);
        }
        else notie.alert(3, data.message,3 );
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});
</script>
{% endblock custom_js %}
