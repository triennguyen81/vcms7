{% extends 'layout.tpl' %}

{% block custom_css %}
{% endblock custom_css %}

{% block body %}
<section id="cart-page" class="page-wrapper">
    <section class="container">
        <div class="row">
            <div class="col-md-3">
                <section class="detail-page sidebar-top">
                    {% include 'Product/category_menu.tpl' %}
                </section>
            </div>
            <div class="col-md-9">
                <h1 class="pull-left">Giỏ hàng</h1>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="info-cart">
				{% if listProduct is not empty %}
					<form method="post" action="{{ MODULE_URL }}updateAmount">
					<table class="table table-bordered">
						<thead>
							<tr>
								<th>Hình minh họa</th>
								<th>Tên sản phẩm</th>
								<th style="width: 150px">Số lượng</th>
								<th>Đơn giá</th>
								<th>Tổng cộng</th>
								<th>Xoá</th>
							</tr>
						</thead>
						<tbody>
						{% for productId,product in listProduct %}
							<tr>
								<th>
									<div class="thumbnail">
										<a href="{{ product.getItemSlug }}" title="{{ product.getTitle }}" class="img-responsive">
											<img src="{{ listProductImgs[productId].getImageThumbUrl(115, 115, 2) }}" alt="{{ product.getTitle }}">
										</a>
									</div>
								</th>
								<td><h2>{{ product.getTitle }}</h2></td>
								<td>
									<div class="form-group">
										<input name="product_amount[]" class="form-control input_product_amount" type="number" value="{{ cart[productId] }}" min="1" max="10" />
										<input type="hidden" name="hd_product_id[]" value="{{ productId }}">
									</div>
								</td>
								<td>
									<span class="text-danger">{{ product.getPrice | number_format }} VND</span>
								</td>
								<td>
									<span class="text-danger">{{ (product.getPrice * cart[productId]) | number_format }} VND</span>
								</td>
								<td style="text-align: center">
									<a href="{{ MODULE_URL }}remove/{{ productId }}" title="{% lang cart_remove_product = 'Bỏ sản phẩm này khỏi giỏ hàng' %}" class="btn btn-danger">
										<i class="fa fa-trash" aria-hidden="true"></i>
									</a>
								</td>
							</tr>
						{% endfor %}
						</tbody>
					</table>
					<div class="price-cart">
						<div class="pull-left">
							<button class="btn btn-success" type="submit">
								<i class="fa fa-refresh" aria-hidden="true"></i>
								{% lang cart_update_amount = 'Cập nhật số lượng' %}
							</button>
							<a href="{{ BASE_URL }}product" title="{% lang cart_buy_more = 'Mua tiếp' %}" class="btn btn-primary">
								<i class="fa fa-shopping-cart" aria-hidden="true"></i>
								<span>{% lang cart_buy_more = 'Mua tiếp' %}</span>
							</a>
							<a class="btn btn-info" href="{{ BASE_URL }}order" title="{% lang order_checkout = 'Thanh toán đơn hàng' %}">
								<i class="fa fa-credit-card" aria-hidden="true"></i>
								<span>{% lang order_checkout = 'Thanh toán đơn hàng' %}</span>
							</a>
						</div>
						<div class="total-cart pull-right">
							<h3>
								<span class="label label-primary">{{ cartTotalPrice | number_format }} VND</span>
							</h3>
						</div>

						<div class="clearfix"></div>
					</div><!-- .price-cart -->
					</form>
				{% endif %}
				</div><!-- .info-cart -->
            </div><!-- .col-md-12 -->
        </div><!-- .row -->
    </section><!-- .container -->
</section><!-- #cart-page -->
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
