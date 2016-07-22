{% extends 'layout.tpl' %}

{% block custom_css %}
<style type="text/css">

</style>
{% endblock custom_css %}

{% block body %}
<section class="account">
	<div class="container">
		<h1>{% lang user_account_management = 'Quản lý tài khoản thành viên' %}</h1>
		<div class="col-md-3">
			{% include 'User/sidebar.tpl' %}
		</div> <!-- end col-md-2 title-recruitment -->

		<div class="col-md-9">
			<div class="panel panel-default">
				<div class="panel-heading">
					<div class="pull-left">
						<h4>{% lang user_account_info = 'Thông tin tài khoản' %}</h4>
					</div>
					<div class="pull-right">
						<a href="{{ MODULE_URL }}account" title="{% lang user_update_account_info = 'Cập nhật thông tin tài khoản' %}">
							{% lang global_edit = 'Chỉnh sửa' %} <i class="fa fa-angle-right" aria-hidden="true"></i>
						</a>
					</div>
					<div class="clearfix"></div>
				</div>
				<div class="panel-body">
					<div class="table-responsive">
						<table class="table table-bordered">
						<tr>
							<th>{% lang user_full_name = 'Họ và tên' %}:</th>
							<td>{{ userLogined.getName }}</td>
						</tr>
						<tr>
							<th>{% lang global_email = 'Email' %}</th>
							<td>{{ userLogined.getEmail }}</td>
						</tr>
						<tr>
							<th>{% lang user_birthday = 'Ngày sinh' %}</th>
							<td>{{ userLogined.getBirthdayDate }}</td>
						</tr>
						<tr>
							<th>{% lang user_gender = 'Giới tính' %}</th>
							<td>{{ userLogined.getGenderText }}</td>
						</tr>
						</table>
					</div>
				</div>
			</div>

			<div class="panel panel-default">
				<div class="panel-heading">
					<div class="pull-left">
						<h4>{% lang user_new_order = 'Các đơn hàng mới đặt chưa xử lý' %}</h4>
					</div>
					<div class="pull-right">
						<a href="{{ MODULE_URL }}order" title="{% lang global_view_all = 'Xem tất cả' %}">
							{% lang global_view_all = 'Xem tất cả' %} <i class="fa fa-angle-right" aria-hidden="true"></i>
						</a>
					</div>
					<div class="clearfix"></div>
				</div>
				<div class="panel-body">
				{% if listOrdersNew is not empty %}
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
							{% for order in listOrdersNew %}
								<tr>
									<td>
										<a href="{{ MODULE_URL }}order/{{ order.getId }}" title="{% lang user_view_order_detail = 'Xem chi tiết đơn hàng' %}">
											<strong>{{ order.getId }}</strong>
										</a>
									</td>
									<td>
										<a href="{{ MODULE_URL }}order/{{ order.getId }}" title="{% lang user_view_order_detail = 'Xem chi tiết đơn hàng' %}">
											{{ order.getOrderDate }}
										</a>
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
										<a href="{{ MODULE_URL }}orderCancel/{{ order.getId }}" class="btn btn-danger" title="{% lang order_cancel = 'Hủy đơn hàng' %}">
											<i class="fa fa-remove"></i>
										</a>
									</td>
								</tr>
							{% endfor %}
							</tbody>
						</table>
					</div><!-- .table-responsive -->
				{% endif %}
				</div><!-- .panel-body -->
			</div><!-- .panel -->
		</div><!-- .col-md-9 -->
	</div><!-- .container -->
</section><!-- .account -->
{% endblock body %}

{% block custom_js %}

{% endblock custom_js %}