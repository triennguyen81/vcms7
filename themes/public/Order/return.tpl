{% extends 'layout.tpl' %}

{% block custom_css %}
<style type="text/css">
.table > tbody > tr > .thick-line{
    border-top: 2px solid
}
.table > tbody > tr > .no-line{
    border-top: 0
}
</style>
{% endblock custom_css %}

{% block body %}
<section class="check_out">
    <div class="container">
    {% if order is not empty %}
        <div class="row">
            <div class="col-md-12">
                <h2 class="pull-left">{% lang order_success_info = 'Thông tin đơn hàng' %}</h2>
                <h2 class="pull-right">{% lang order_success_sku='Mã đơn hàng:'%} <span class="label label-primary">#{{ order.getCode }}</span></h2>
                <div class="clearfix"></div>
                <hr>
                <div class="row">
                    <div class="col-xs-6">
                        <address>
                            <strong>{% lang order_success_info_recive='Thông tin người nhận:' %}</strong><br>
                            {% lang order_success_name_reciver='Tên:'%} {{ order.getReceiverName }}<br>
                            {% lang order_success_address_reciver='Địa chỉ:'%} {{ order.getReceiverAddress }}<br>
                            {% lang order_success_phone_reciver='Điện thoại:'%} {{ order.getReceiverPhone }}<br>
                        </address>
                    </div>
                    <div class="col-xs-6 text-right">
                        <address>
                            <strong>{% lang order_success_info_buy='Thông tin người mua:' %}</strong><br>
                            {% lang order_success_name_reciver='Tên:'%} {{ order.getName }}<br>
                            {% lang order_success_address_reciver='Địa chỉ:'%} {{ order.getAddress }}<br>
                            {% lang order_success_phone_reciver='Điện thoại:'%} {{ order.getPhone }}<br>
                        </address>
                    </div>
                </div><!-- .row -->
                <div class="row">
                    <div class="col-xs-6">
                        <address>
                            <strong>{% lang order_success_method = 'Phương thức thanh toán:' %}</strong>
                            {% set paymentType = constant("VSPaymentType::TYPE") %}
                            <span class="label label-info">{{ LANG.t("order_payment_type_"~order.getPaymentType,paymentType[order.getPaymentType]) }}</span><br>
                            <strong>{% lang order_success_status = 'Tình trạng đơn hàng:' %}</strong>
                            <span class="label label-info">{{ LANG.t("order_status_"~order.getStatus,orderStatus[order.getStatus]) }}</span>
                        </address>
                    </div>
                    <div class="col-xs-6 text-right">
                        <address>
                            <strong>{% lang order_success_date = 'Ngày đặt:' %}</strong><br>
                            <span class="label label-default">{{ order.getCreatedAt|date('d/m/Y') }}</span>
                        </address>
                    </div>
                </div><!-- .row -->

                <div class="panel panel-success">
                    <div class="panel-heading">
                        <h3 class="panel-title"><strong>{% lang order_success_list_product = 'Danh sách sản phẩm' %}</strong></h3>
                    </div>
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table class="table table-condensed">
                                <thead>
                                    <th class="text-center" style="width: 100px">{% lang order_success_product_sku = 'Mã sản phẩm' %}</th>
                                    <th class="text-center" style="width: 300px">{% lang order_success_product = 'Sản phẩm' %}</th>
                                    <th class="text-center" style="width: 100px">{% lang order_success_quantity = 'Số lượng' %}</th>
                                    <th class="text-right">{% lang order_success_price = 'Đơn giá' %}</th>
                                    <th class="text-right">{% lang order_success_total = 'Thành tiền' %}</th>
                                </thead>
                                <tbody>
                                {% for item in order.items %}
                                    <tr>
                                        <td>{{ item.getSku }}</td>
                                        <td style="width: 250px">
                                            <a href="{{ BASE_URL }}product/detail/{{ item.getProductId }}">{{ item.getTitle }}</a>
                                        </td>
                                        <td class="text-center" style="width: 50px">{{ item.getQuantity }}</td>
                                        <td class="text-right">{{ item.getSellPrice|number_format }} {% lang product_currency_default = 'VNĐ' %}</td>
                                        <td class="text-right">{{ item.getTotal|number_format }} {% lang product_currency_default = 'VNĐ' %}</td>
                                    </tr>
                                {% endfor %}
                                    <tr>
                                        <td class="thick-line"></td>
                                        <td class="thick-line"></td>
                                        <td class="thick-line"></td>
                                        <td class="thick-line text-right"><strong>{% lang order_success_shipping = 'Phí vận chuyển' %}</strong></td>
                                        <td class="thick-line text-right">
                                            <span class="label label-info">
                                            {% if order.getShippingFee < 0 %}
                                                <a title="{% lang noedit order_contact_title = "Chúng tôi sẽ liên hệ báo chi phí vận chuyển qua điện thoại hoặc email" %}">
                                                {% lang order_contact = "Liên hệ"%}</a>
                                            {% elseif order.getShippingFee > 0 %}
                                                {{ order.getShippingFee|number_format }} {% lang product_currency_default = 'VNĐ' %}
                                            {% else %}
                                                {% lang order_free = "Miễn phí" %}
                                            {% endif %}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="no-line"></td>
                                        <td class="no-line"></td>
                                        <td class="no-line"></td>
                                        <td class="no-line text-right"><strong>{% lang order_success_total_build='Tổng cộng'%}</strong></td>
                                        <td class="no-line text-right">
                                            {% set shippingFee = 0 %}
                                            {% if order.getShippingFee > 0 %}{% set shippingFee = order.getShippingFee %}{% endif %}
                                            <span class="label label-danger">{{ (order.getTotal+shippingFee)|number_format }} {% lang product_currency_default = 'VNĐ' %}</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div><!-- .panel-body -->
                </div><!-- .panel-success -->
            </div>
        </div>
    {% endif %}
    </div>
</section>
{% endblock %}
