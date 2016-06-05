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
			{% include 'partials/breadcrumb.tpl' %}

			<div class="main-account">
				<div class="row">
					<div class="col-md-3">
						{% include 'User/sidebar.tpl' %}
					</div> <!-- end col-md-2 title-recruitment -->

					<div class="col-md-9">
						<div class="panel panel-success"">
							<div class="panel-heading">{% lang order_receiver_info = 'Thông tin người nhận' %}</div>
							<div class="panel-body">
								<p>
									<em>{% lang global_name = 'Tên' %}</em>:
									<strong class="text-success">{{ userOrder.getReceiverName }}</strong>
								</p>
								<p>
									<em>{% lang global_phone = 'Số điện thoại' %}</em>:
									<strong class="text-success">{{ userOrder.getReceiverPhone }}</strong>
								</p>
								<p>
									<em>{% lang global_email = 'Email' %}</em>:
									<strong class="text-success">{{ userOrder.getReceiverEmail }}</strong>
								</p>
								<p>
									<em>{% lang global_address = 'Địa chỉ' %}</em>:
									<strong class="text-success">{{ userOrder.getReceiverAddress }}</strong>
								</p>
							</div>
						</div><!-- .panel -->

						<div class="table-responsive">
							<table class="table table-bordered">
								<thead>
									<tr>
										<th>#</th>
										<th>{% lang global_name = 'Tên' %}</th>
										<th>{% lang global_image = 'Hình ảnh' %}</th>
										<th>{% lang global_description = 'Mô tả' %}</th>
										<th>{% lang global_price = 'Giá' %}</th>
										<th>{% lang global_amount = 'Số lượng' %}</th>
										<th>{% lang global_sum = 'Tổng' %}</th>
									</tr>
								</thead>
								<tbody>
								{% for obj in userOrder.getObjects %}
									<tr>
										<td>{{ obj.item_id }}</td>
										<td>{{ obj.title }}</td>
										<td>
											{% if obj.image %}
												<img src="{{ obj.image }}" alt="{{ obj.title }}" class="img-responsive" style="max-width: 150px">
											{% endif %}
										</td>
										<td>{{ obj.description }}</td>
										<td>{{ obj.price | number_format }} {{ obj.currency }}</td>
										<td>{{ obj.amount }}</td>
										<td>
											<strong>{{ (obj.price * obj.amount) | number_format }}  {{ obj.currency }}</strong>
											</td>
									</tr>
								{% endfor %}
								</tbody>
								<tfoot>
									<tr>
										<td colspan="5"></td>
										<td class="success">
											<strong>{% lang order_total_money = 'Tổng tiền' %}</strong>
										</td>
										<td>
											<span class="label label-danger">{{ userOrder.getOrderTotal | number_format }} VND</span>
										</td>
									</tr>
								</tfoot>
							</table>
						</div><!-- .table-responsive -->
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