{% extends 'layout.tpl' %}
{% block header %}{% lang order_index_header = "Quản lý đơn hàng" %} {% endblock %}
{% block body %}
<div class="col-md-12">
    <form id="form_multi_update_orders" action="{{ MODULE_URL }}MultiUpdate" method="post">
        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">{% lang order_list_title = "Danh sách đơn hàng" %}</h3>
            </div>
            <div class="box-body">
                <div class="table-responsive">
                    <table class="table">
                        <tr>
                            <th>#</th>
                            <th>{% lang order_user = "Người đặt" %}</th>
                            <th>{% lang global_email = "Email" %}</th>
                            <th>{% lang global_phone = "Số điện thoại" %}</th>
                            <th>
                                <a title="{% lang order_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}index&sort=created_at{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                    {% lang order_date = "Ngày đặt hàng" %}
                                </a>
                            </th>
                            <th style="width: 150px;">
                                <a title="{% lang article_sort = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}index&sort=status{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                    {% lang global_status = "Trạng thái" %}
                                </a>
                            </th>
                            <th>{% lang order_action = "Tác vụ" %}</th>
                        </tr>
                        {% set orderStatuses = constant("VSOrderStatus::STATUS") %}
                        {% for orderId,order in orders %}
                        <tr>
                            <td>{{ order.getId }}</td>
                            <td>{{ order.getName }}</td>
                            <td>{{ order.getEmail }}</td>
                            <td>{{ order.getPhone }}</td>
                            <td>{{ order.getCreatedAt|date('d/m/Y') }}</td>
                            <td>
                                <select data-id="{{ order.getId }}" class="order-status form-control">
                                    {% for value,status in orderStatuses %}
                                    <option value="{{ value }}"{% if order.getStatus == value %} selected{% endif %}{% if value < constant('VSOrderStatus::DELIVERY') or order.getStatus == constant('VSOrderStatus::CHECKING_OUT') %} disabled{% endif %}>{{ LANG.t('order_status_'~value,status) }}</option>
                                    {% endfor %}
                                </select>
                            </td>
                            <td>
                                <button type="button" class="btn btn-warning" title="{% lang order_view_detail = "Xem chi tiết đơn hàng" %}" data-toggle="lightbox" data-remote="{{ MODULE_URL }}detail/{{ order.getId }}" data-title="{% lang order_title = "Đơn đặt hàng" %} #{{ order.getId }}" data-width="1000">
                                    <i class="fa fa-shopping-cart"></i>
                                </button>
                                {% if order.getStatus==constant("VSOrderStatus::PENDING_UNPAID") %}
                                <button type="button" class="btn btn-info" title="{% lang order_query = "Quá trình thanh toán chưa hoàn tất, bạn cần kiểm tra lại tình trạng từ cổng thanh toán" %}">
                                    <i class="fa fa-exclamation"></i>
                                </button>
                                {% endif %}
                            </td>
                        </tr>
                        {% endfor %}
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
