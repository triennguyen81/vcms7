{% extends 'layout.tpl' %}

{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datepicker/datepicker3.css">
{% endblock custom_css %}

{% block body %}

<section id="user"><!--user-->
	<div class="container">
		<div class="row">
			<div class="col-md-3 col-sm-4">
				{% include 'User/sidebar.tpl' %}
			</div>
			<div class="col-md-9 col-sm-8 info-user">
				<p>{% lang user_history_order='Lịch sử đặt hàng'%}</p>
				<div class="info">
					<form action="{{ MODULE_URL }}history" method="get">
						<div class="picker-container date">
							<div><span>{% lang user_order_from='Từ ngày'%}</span><input type='text' name="order_from" value="{{ REQUEST.get('order_from') }}" class="datepicker form-control" /><img src="{{PUBLIC_ASSETS_URL}}img/icon/calenda.png"></div>
							<div><span>{% lang user_order_to='Đến ngày'%}</span><input type='text' name="order_to" value="{{ REQUEST.get('order_to') }}" class="datepicker form-control" /><img src="{{PUBLIC_ASSETS_URL}}img/icon/calenda.png"></div>
						</div>
						<button type="submit">{% lang user_order_dearch='Tìm kiếm'%}</button>
					</form>
					<p class="ptitle"><strong>{% lang user_order_list='Danh sách đơn hàng'%}</strong></p>
					{% if orders is not empty %}
						<div class="table-responsive"><!--table-responsive-->
							{% include 'partials/paging.tpl' %}
							<table class='table table-user-oder'>
								<thead>
									<tr>
										<th>{% lang order_code = "Mã đơn hàng" %}</th>
										<th>{% lang order_date = "Ngày đặt hàng" %}</th>
										<th>{% lang order_payment_method = "Phương thức thanh toán" %}</th>
										<th>{% lang order_total = "Tổng tiền" %}</th>
										<th>{% lang order_status = "Trang thái đơn hàng" %}</th>
									</tr>
								</thead>
								<tbody>
                                {% set orderStatus = constant("VSOrderStatus::STATUS") %}
                                {% set paymentType = constant("VSPaymentType::TYPE") %}
								{% for order in orders %}
									<tr>
										<td><a href="{{ MODULE_URL }}detail/{{ order.getId }}" title="{% lang user_view_order_detail = 'Xem chi tiết đơn hàng' %}">{{ order.getCode }}</a></td>
										<td>{{ order.getCreatedAt|date('d/m/Y') }}</td>
										<td>{% if paymentType[order.getPaymentType] %}{{ LANG.t("order_payment_type_"~order.getPaymentType,paymentType[order.getPaymentType]) }}
											{% else %}
											<a href="{{ MODULE_URL }}payment/{{ order.getId }}" title="Bạn chưa xác nhận phương thức thanh toán để hoàn tất đơn hàng, bấm vào đây để hoàn thành các bước tiếp theo">Chưa xác nhận</a>
											{% endif %}</td>
										<td style="text-align:right;">{{ order.getTotal | number_format }} vnđ</td>
										<td>
											{{ LANG.t("order_status_"~order.getStatus,orderStatus[order.getStatus]) }}
										</td>
									</tr>
								{% endfor %}
								</tbody>
							</table>
							{% include 'partials/paging.tpl' %}
						</div>	<!--table-responsive-->
					{% else %}
						<div class="alert alert-info" role="alert">
							<i class="fa fa-info-circle" style="margin-right: 20px"></i>{% lang user_order_empty_list = 'Chưa có đơn hàng nào được đặt.' %}
						</div>
					{% endif %}
				</div>
			</div>
		</div>
	</div><!-- ... -->
</section>


{% endblock body %}

{% block custom_js %}
{% include 'partials/daterange.picker.tpl' %}
{% endblock custom_js %}
