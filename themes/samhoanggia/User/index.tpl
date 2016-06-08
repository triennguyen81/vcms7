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
				<h3>{% lang user_account_management = 'Quản lý tài khoản thành viên' %}</h3>
			</div>
		</div>
		<section class="container">
			<div class="main-account">
				<div class="row">
					<div class="col-md-3">
						{% include 'User/sidebar.tpl' %}
					</div> <!-- end col-md-2 title-recruitment -->

					<div class="col-md-9">
						<div class="main-content-account">
							<div id="info-account">
								<div class="info-top">
									<div class="title-info">
										<div class="pull-left">
											<p>{% lang user_account_info = 'Thông tin tài khoản' %}</p>
										</div>
										<div class="pull-right">
											<a href="{{ MODULE_URL }}account" title="{% lang user_update_account_info = 'Cập nhật thông tin tài khoản' %}">
												{% lang global_edit = 'Chỉnh sửa' %} <i class="fa fa-angle-right" aria-hidden="true"></i>
											</a>
										</div>
									</div>
									<div class="content-info">
										<p><span>{% lang user_full_name = 'Họ và tên' %}:</span>{{ userLogined.getName }}</p>
										<p><span>{% lang global_email = 'Email' %}:</span>{{ userLogined.getEmail }}</p>
										<p><span>{% lang user_birthday = 'Ngày sinh' %}:</span>{{ userLogined.getBirthdayDate }}</p>
										<p><span>{% lang user_gender = 'Giới tính' %}:</span>{{ userLogined.getGenderText }}</p>
										<div class="clearfix"></div>
									</div>
								</div>
								<div class="title-info-order title-info">
									<div class="pull-left">
										<p>{% lang user_new_order = 'Các đơn hàng mới đặt chưa xử lý' %}</p>
									</div>
									<div class="pull-right">
										<a href="{{ MODULE_URL }}order" title="{% lang global_view_all = 'Xem tất cả' %}">
											{% lang global_view_all = 'Xem tất cả' %} <i class="fa fa-angle-right" aria-hidden="true"></i>
										</a>
									</div>
								</div>
								{% if listOrdersNew is not empty %}
									<div class="content-info-order">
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
									</div><!-- .content-info-order -->
								{% endif %}
							</div><!-- .info-account -->
						</div><!-- .main-content-account -->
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