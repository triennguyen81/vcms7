{% extends 'layout.tpl' %}

{% block custom_css %}
<style type="text/css">

</style>
{% endblock custom_css %}

{% block body %}

<section class="detail-page">
	<div class="main-home">
		<div class="banner-page">
			<img src="{{ PUBLIC_ASSETS_URL }}img/banner-page.png" alt="">
			<div class="title-banner-page">
				<h3>{% lang user_order_management = 'Quản lý đơn hàng' %}</h3>
			</div>
		</div>
		<section class="container">
			{% include 'partials/breadcrumb.tpl' %}

			<div class="main-account">
				<div class="row">
					<div class="col-md-3">
						{% include 'User/sidebar.tpl' %}
					</div> <!-- end col-md-2 title-recruitment -->

					<div class="col-md-9">
					{% if listOrders is not empty %}
						<div class="table-responsive">
							<table class="table table-bordered">
								<thead>
									<tr>
										<th>#</th>
										<th>{% lang order_date = 'Ngày đặt hàng' %}</th>
										<th>{% lang order_total_money = 'Tổng tiền' %}</th>
										<th>{% lang order_status = 'Trạng thái đơn hàng' %}</th>
										<th>{% lang global_cancel = 'Hủy' %}</th>
									</tr>
								</thead>
								<tbody>
								{% for order in listOrders %}
									<tr>
										<th scope="row">
											<a href="{{ MODULE_URL }}order/{{ order.getId }}" title="{% lang user_view_order_detail = 'Xem chi tiết đơn hàng' %}">
												<strong>{{ order.getId }}</strong>
											</a>
										</th>
										<td>
											<a href="{{ MODULE_URL }}order/{{ order.getId }}" title="{% lang user_view_order_detail = 'Xem chi tiết đơn hàng' %}">
												{{ order.getOrderDate }}
											</a>
										</td>
										</td>
										<td>
											<a href="{{ MODULE_URL }}order/{{ order.getId }}" title="{% lang user_view_order_detail = 'Xem chi tiết đơn hàng' %}">
												{{ order.getOrderTotal | number_format }} VND
											</a>
										</td>
										<td>
											{% if order.checkStatusNew %}
												<span class="label label-info">{% lang order_status_new = 'Mới đặt' %}</span>
											{% endif %}

											{% if order.checkStatusProcessed %}
												<span class="label label-primary">{% lang order_status_processed = 'Đã xử lý' %}</span>
											{% endif %}

											{% if order.checkStatusSuccess %}
												<span class="label label-success">{% lang order_status_success = 'Thành công' %}</span>
											{% endif %}

											{% if order.checkStatusCancel %}
												<span class="label label-danger">{% lang order_status_cancel = 'Hủy' %}</span>
											{% endif %}
										</td>
										<td>
											{% if not order.checkStatusCancel %}
												<a href="{{ MODULE_URL }}orderCancel/{{ order.getId }}" class="btn btn-danger" title="{% lang order_cancel = 'Hủy đơn hàng' %}">
													<i class="fa fa-remove"></i>
												</a>
											{% endif %}
										</td>
									</tr>
								{% endfor %}
								</tbody>
							</table>
						</div><!-- .table-responsive -->
					{% else %}
						<div class="alert alert-info" role="alert">
							<i class="fa fa-info-circle" style="margin-right: 20px"></i>{% lang user_order_empty_list = 'Chưa có đơn hàng nào được đặt.' %}
						</div>
					{% endif %}
					</div><!-- .col-md-9 -->
				</div><!-- .row -->
			</div><!-- .main-account -->
		</section><!-- .container -->
	</div><!-- .main-home -->
</section><!-- #detail-page -->

{% endblock body %}

{% block custom_js %}
{#<script type="text/javascript">
$(document).ready(function(){

});
</script>#}
{% endblock custom_js %}