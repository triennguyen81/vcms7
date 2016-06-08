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
                                    {{ users[ordersUsers[orderId]].getName }}
                                {% endif %}
                            </td>
                            <td>{{ item.getReceiverName }}</td>
                            <td>{{ item.getReceiverEmail }}</td>
                            <td>{{ item.getReceiverPhone }}</td>
                            <td>{{ item.getReceiverAddress }}</td>
                            <td>{{ item.getOrderDate }}</td>
                            <td id="td-{{ item.getId }}">

                            </td>
                            <td>
                                <hasperm>
                                <button type="button" class="btn btn-default" title="{{ LANG.t('order_view_detail', "Xem chi tiết đơn hàng") }}" data-toggle="lightbox" data-remote="{{ MODULE_URL }}detail/{{ item.getId }}" data-title="{{ LANG.t('order_title', "Đơn đặt hàng") }} #{{ item.getId }}">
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
{% endblock custom_js %}
