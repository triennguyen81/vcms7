{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('order_index_header', "Quản lý đơn hàng") }} {% endblock %}
{% block body %}
<div class="col-md-12">
    <form id="form_multi_update_orders" action="{{ MODULE_URL }}MultiUpdate" method="post">
        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">{{ LANG.t('order_list_title',"Danh sách đơn hàng") }}</h3>
            </div>
            <div class="box-body">
                <div class="table-responsive">
                    <table class="table">
                        <tr>
                            <th>#</th>
                            <th>{{ LANG.t('order_user', "Thành viên") }}</th>
                            <th>{{ LANG.t('global_fullname',"Họ Tên") }}</th>
                            <th>{{ LANG.t('global_email',"Email") }}</th>
                            <th>{{ LANG.t('global_phone',"Số điện thoại") }}</th>
                            <th>{{ LANG.t('global_address',"Địa chỉ") }}</th>
                            <th>{{ LANG.t('order_date', "Ngày đặt hàng") }}</th>
                            <th style="width: 80px">{{ LANG.t('global_status', "Trạng thái") }}</th>
                            <th>{{ LANG.t('order_view_detail', "Xem chi tiết") }}</th>
                        </tr>
                        {% for orderId,item in items%}
                        <tr>
                            <td>{{ item.getId }}</td>
                            <td>
                                {% if ordersUsers[orderId] %}
                                    <span class="label label-primary">
                                        {{ users[ordersUsers[orderId]].getName }}
                                    </span>
                                {% endif %}
                            </td>
                            <td>{{ item.getReceiverName }}</td>
                            <td>{{ item.getReceiverEmail }}</td>
                            <td>{{ item.getReceiverPhone }}</td>
                            <td>{{ item.getReceiverAddress }}</td>
                            <td>{{ item.getOrderDate }}</td>
                            <td data-value="{{ item.getStatus }}">
                                {% if item.checkStatusNew %}
                                    <a href="#" class="order_status" data-type="select" data-pk="{{ orderId }}" data-url="{{ MODULE_URL }}updateStatus" data-title="{% lang order_change_status = 'Đổi trạng thái đơn hàng' %}">
                                        <span class="label label-info">{% lang order_status_new = 'Mới đặt' %}</span>
                                    </a>
                                {% endif %}

                                {% if item.checkStatusProcessed %}
                                    <a href="#" class="order_status" data-type="select" data-pk="{{ orderId }}" data-url="{{ MODULE_URL }}updateStatus" data-title="{% lang order_change_status = 'Đổi trạng thái đơn hàng' %}">
                                        <span class="label label-primary">{% lang order_status_processed = 'Đã xử lý' %}</span>
                                    </a>
                                {% endif %}

                                {% if item.checkStatusSuccess %}
                                    <span class="label label-success">{% lang order_status_success = 'Thành công' %}</span>
                                {% endif %}

                                {% if item.checkStatusCancel %}
                                    <span class="label label-danger">{% lang order_status_cancel = 'Hủy' %}</span>
                                {% endif %}
                            </td>
                            <td>
                                <hasperm>
                                <button type="button" class="btn btn-warning" title="{{ LANG.t('order_view_detail', "Xem chi tiết đơn hàng") }}" data-toggle="lightbox" data-remote="{{ MODULE_URL }}detail/{{ item.getId }}" data-title="{{ LANG.t('order_title', "Đơn đặt hàng") }} #{{ item.getId }}" data-width="1000">
                                    <i class="fa fa-shopping-cart"></i>
                                </button>
                                </hasperm>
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
jQuery(function ($) {
    $(document).ready(function() {
        $('.order_status').editable({
            value: 1,
            source: [
            {% for key,value in listOrderStatus %}
                {value: {{ key }}, text: '{{ value }}'},
            {% endfor %}
            ],
            display: function(value, response) {
                return false;
            },
            success: function(response) {
                if(response.status == 'error') {
                    return response.msg;
                }

                location.reload();
                // $(this).html(response.value);
            }
        });
    });
});
</script>
{% endblock custom_js %}
