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
				<h3>Thư ngỏ</h3>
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
								<div class="content-info-order">
									<table class="table table-bordered">
										<thead>
											<tr>
												<th><p>Mã đơn hàng</p></th>
												<th>
													<p>Sản phẩm</p>
												</th>
												<th><p>Ngày mua</p></th>
												<th><p>Số lượng</p></th>
												<th><p>Tổng tiền</p></th>
												<th><p>Trạng thái đơn hàng</p></th>
											</tr>
										</thead>
										<tbody>
											<tr>
												<th scope="row">
													<h6>575314876</h6>
												</th>
												<td>
													<div class="content-info-bill">
														<h5>RAY - BAN Lorem ipsum dolor sit 5762</h5>
													</div>
												</td>
												<td><p>13/10/2016</p>
												</td>
												<td><p>1</p>
												</td>
												<td><p>2.400.000đ</p>
												</td>
												<td><p class="success">Giao hàng thành công</p>
													<a href="?p=info-account-detail">Chi tiết</a>
												</td>
											</tr>
										</tbody>
									</table>
								</div>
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