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
				<h3>GIỎ HÀNG</h3>
			</div>
		</div>
		<section class="container">
			<div id="breadcrumb">
				<ul class="list breadcrumb">
					<li><a href=""><i class="fa fa-home"></i></a></li>
					<li>Giỏ hàng</li>
				</ul>
				<div class="clearfix"></div>
			</div><!-- #breadcrumb -->

			<div class="info-cart">
			{% if listProduct is not empty %}
				<form method="post" action="{{ MODULE_URL }}updateAmount">
				<table class="table table-bordered">
					<thead>
						<tr>
							<th>
								<p>Sản phẩm</p>
							</th>
							<th><p>Mã sản phẩm</p></th>
							<th><p>Số lượng</p></th>
							<th><p>Đơn giá</p></th>
							<th><p>Tổng cộng</p></th>
							<th><p>Xoá</p></th>
						</tr>
					</thead>
					<tbody>
					{% for productId,product in listProduct %}
						<tr>
							<th scope="row">
								<div class="item-info-product">
									<a href="{{ product.getItemSlug }}" title="{{ product.getTitle }}">
										<div class="image">
											<img src="{{ listProductImgs[productId].getImageThumbUrl(115, 115, 2) }}" alt="{{ product.getTitle }}">
										</div>
										<h4>{{ product.getTitle }}</h4>
									</a>
								</div>
							</th>
							<td><h6>{{ product.getCode }}</h6></td>
							<td>
								<div class="form-group">
									<input name="product_amount[]" class="form-control input_product_amount" type="number" value="{{ cart[productId] }}" min="1" max="10" />
									<input type="hidden" name="hd_product_id[]" value="{{ productId }}">
								</div>
							</td>
							<td>
								<p>{{ product.getPrice | number_format }} VND</p>
							</td>
							<td>
								<p>{{ (product.getPrice * cart[productId]) | number_format }} VND</p>
							</td>
							<td>
								<div class="remove">
									<a href="{{ MODULE_URL }}remove/{{ productId }}" title="{% lang cart_remove_product = 'Bỏ sản phẩm này khỏi giỏ hàng' %}">
										<i class="fa fa-trash" aria-hidden="true"></i>
									</a>
								</div>
							</td>
						</tr>
					{% endfor %}
					</tbody>
				</table>
				<div class="price-cart">
					<div class="open-cart-detail">
						<button class="btn btn-lg btn-success" type="submit">
							<i class="fa fa-refresh" aria-hidden="true"></i>
							{% lang cart_update_amount = 'Cập nhật số lượng' %}
						</button>
						<a href="{{ BASE_URL }}" title="{% lang cart_buy_more = 'Mua tiếp' %}" class="buy_more btn">
							<i class="fa fa-shopping-cart" aria-hidden="true"></i>
							<span>{% lang cart_buy_more = 'Mua tiếp' %}</span>
						</a>
						<a class="bill btn" href="" title="{% lang order_checkout = 'Thanh toán đơn hàng' %}">
							<i class="fa fa-credit-card" aria-hidden="true"></i>
							<span>{% lang order_checkout = 'Thanh toán đơn hàng' %}</span>
						</a>
					</div>
					<div class="total-cart">
						<p>{% lang cart_total_price = 'Tổng tiền' %}</p>
						<div class="price-total">
							<h3>{{ cartTotalPrice | number_format }} VND</h3>
						</div>
					</div>
				</div><!-- .price-cart -->
				</form>
			{% endif %}
			</div><!-- .info-cart -->
		</section>
	</div><!-- .main-home -->
</section><!-- #detail-page -->
{% endblock body %}

{% block custom_js %}
<script type="text/javascript">
$(document).ready(function(){
	$('.input_product_amount').bootstrapNumber();

	{% if listProduct is empty %}
		swal('{% lang global_notice = "Thông báo" %}', '{% lang cart_empty = "Giỏ hàng rỗng!" %}', 'info');
	{% endif %}
});
</script>
{% endblock custom_js %}
