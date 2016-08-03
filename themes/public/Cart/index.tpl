{% extends 'layout.tpl' %}

{% block custom_css %}
{% endblock custom_css %}

{% block body %}
<section class="container">
	<div class="check-out">
		<h1>{% lang cart_title = 'Giỏ hàng' %}</h1>
		{% if listProduct is not empty %}
			<form method="post" action="{{ MODULE_URL }}update">
			<div class="table-responsive">
				<table class="table table-bordered">
					<thead>
						<tr>
							<th style="text-align:center">
								<button name="btn-remove" class="btn btn-danger" type="submit" value="1">
									<i class="fa fa-trash" aria-hidden="true"></i>
								</button>
							</th>
							<th>{% lang cart_item = 'Sản phẩm' %}</th>
							<th>
								<button name="btn-update-amount" class="btn btn-success" type="submit" value="1">
									<i class="fa fa-refresh" aria-hidden="true"></i>
									{% lang cart_update_amount = 'Cập nhật số lượng' %}
								</button>
							</th>
							<th>{% lang cart_price = 'Đơn giá' %}</th>
							<th>{% lang cart_sub_total = 'Tổng' %}</th>
						</tr>
					</thead>
					<tbody>
					{% for productId,product in listProduct %}
						<tr>
							<td style="text-align:center">
								<input type="checkbox" name="product_ids[]" value="{{ productId }}">
							</td>
							<td class="ring-in">
								<a href="{{ product.getItemSlug }}" title="{{ product.getTitle }}" class="at-in">
									<img src="{{ listProductImgs[productId].getImageThumbUrl(115, 115, 2) }}" alt="{{ product.getTitle }}" class="img-responsive">
								</a>
								<div class="sed">
									<h5>
										<a href="{{ product.getItemSlug }}" title="{{ product.getTitle }}">
											{{ product.getTitle }}
										</a>
									</h5>
									<p>{{ product.getDescription }}</p>
								</div>
							</td>
							<td>
								<div class="form-group">
									<input name="product_amount[]" class="form-control input_product_amount" type="number" value="{{ cart[productId] }}" />
									<input type="hidden" name="amount_product_ids[]" value="{{ productId }}">
								</div>
							</td>
							<td class="text-danger">
								{{ product.getSalesPrice | number_format }}{% lang global_currency_default = 'đ' %}
							</td>
							<td class="text-danger">
								<strong>{{ (product.getSalesPrice * cart[productId]) | number_format }}{% lang global_currency_default = 'đ' %}</strong>
							</td>
						</tr>
					{% endfor %}
					</tbody>
				</table>
			</div><!-- .table-responsive -->
			<div class="cart-bottom">
				<div class="pull-left">
					<a href="{{ BASE_URL }}product" title="{% lang cart_buy_more = 'Mua tiếp' %}" class="btn btn-info">
						<i class="fa fa-shopping-cart" aria-hidden="true"></i>
						<span>{% lang cart_buy_more = 'Mua tiếp' %}</span>
					</a>
					<a class="btn btn-warning" href="{{ BASE_URL }}order" title="{% lang order_checkout = 'Thanh toán đơn hàng' %}">
						<i class="fa fa-credit-card" aria-hidden="true"></i>
						<span>{% lang order_checkout = 'Thanh toán đơn hàng' %}</span>
					</a>
				</div>
				<div class="pull-right">
					<h3>
						{% lang cart_total_price = 'Tổng tiền' %}: <span class="label label-primary">{{ cartTotalPrice | number_format }}{% lang global_currency_default = 'đ' %}</span>
					</h3>
				</div>
			</div>
			</form>
		{% endif %}
		</div><!-- .table-responsive -->
	</div><!-- .check-out -->
</section><!-- .container -->
{% endblock body %}

{% block custom_js %}
<script src="{{ VENDOR_THEME_URL }}bootstrap-number-input/bootstrap-number-input.js" type="text/javascript"></script>
<script type="text/javascript">
$(document).ready(function(){
	$('.input_product_amount').bootstrapNumber();

	{% if listProduct is empty %}
		swal('{% lang global_notice = "Thông báo" %}', '{% lang cart_empty = "Giỏ hàng rỗng!" %}', 'info');
	{% endif %}
});
</script>
{% endblock custom_js %}
