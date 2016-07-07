{% extends 'layout.tpl' %}

{% block custom_css %}
{% endblock custom_css %}

{% block body %}
<section id="main-page">
    {% include 'partials/banner_page.tpl' %}
    <section class="container">
        <div class="row">
            <div class="col-md-3">
                {% include 'partials/sidebar.tpl' %}
            </div>
            <div class="col-md-9">
				{# include 'partials/breadcrumb.tpl' #}
				<div class="info-cart ">
				{% if listProduct is not empty %}
					<form method="post" action="{{ MODULE_URL }}updateAmount">
						<div class="table-responsive">
							<table class="table table-bordered">
								<thead>
									<tr>
										<th>
											<p>Sản phẩm</p>
										</th>
										<th><p>Số lượng  </p></th>
										<th><p>Giá</p></th>
										<th><p>Tổng Tiền</p></th>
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
														<img src="{{ listProductImgs[productId].getImageThumbUrl(101, 68, 2) }}" alt="{{ product.getTitle }}">
													</div>
													<h4>{{ product.getTitle }}</h4>
												</a>
											</div>
										</th>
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
													<i class="fa fa-times" aria-hidden="true"></i>
												</a>
											</div>
										</td>
									</tr>
								{% endfor %}
								</tbody>
							</table>
						</div>
					<div class="price-cart">
						<div class="open-cart-detail">
							<button class="btn btn-lg btn-success" type="submit">
								{% lang cart_update_amount = 'Cập nhật' %}
							</button>
							<a href="{{ BASE_URL }}" title="{% lang cart_buy_more = 'Mua tiếp' %}" class="buy_more btn">
								<span>{% lang cart_buy_more = 'Mua tiếp' %}</span>
							</a>
							<a class="bill btn" href="" title="{% lang order_checkout = 'Huỷ đơn hàng' %}">
								<span>{% lang cart_order_checkout = 'Huỷ đơn hàng' %}</span>
							</a>
						</div>
						<div class="total-cart">
							<p>{% lang cart_total_price = 'Thành tiền' %}</p>
							<div class="price-total">
								<h3>{{ cartTotalPrice | number_format }} VND</h3>
							</div>
						</div>
					</div><!-- .price-cart -->
					</form>
					<div class="form-order">
						<div class="row">
							<div class="col-md-6">
							{% if errorMsgs %}
								<div class="alert alert-danger">
								{% for err in errorMsgs %}
									<p>{{ err }}</p>
								{% endfor %}
								</div>
							{% endif %}
								<form method="post" action="{{ BASE_URL }}order">
									<div class="title-order-bill">
										<h3>{% lang order_receiver_info = 'FORM THÔNG TIN ĐẶT HÀNG' %}</h3>
									</div>
									<div class="form-info-order">
										<div class="row">
											<div class="col-md-6 form-group">
											    <div class="">
											    	<input name="receiver_name" type="text" class="form-control" value="{{ REQUEST.post('receiver_name') ? REQUEST.post('receiver_name') : userLogined.getName }}" placeholder="Họ và tên">
											    </div>
											</div>
											<div class="col-md-6 form-group">

											    <div class="">
											    	<input name="receiver_phone" type="text" class="form-control" value="{{ REQUEST.post('receiver_phone') ? REQUEST.post('receiver_phone') : userLogined.getPhone }}" placeholder="Số điện thoại">
											    </div>
											</div>
											<div class="col-md-6 form-group">
											    <div class="">
											    	<input name="receiver_email" type="text" class="form-control" value="{{ REQUEST.post('receiver_email') ? REQUEST.post('receiver_email') : userLogined.getEmail }}" placeholder="Email">
											    </div>
											</div>
											<div class="col-md-6 form-group">
											    <div class="">
											    	<input name="receiver_address" type="text" class="form-control" value="{{ REQUEST.post('receiver_address') ? REQUEST.post('receiver_address') : userLogined.getAddress }}" placeholder="Địa chỉ">
											    </div>
											</div>
											<div class="col-md-12">
												<div class="">
											    	<input name="receiver_note" type="text" class="form-control" value="{{ REQUEST.post('receiver_note') ? REQUEST.post('receiver_note') : userLogined.getNote }}" placeholder="Ghi chú">
											    </div>
											</div>
										</div>
									</div><!-- .form-info-order -->
									<div class="capcha">
										<div class="form-capcha">
											<div class="row">
												<div class="col-md-6 form-group">
											    	<div id="img_cap">
														<img src="{{ captchaOrder }}" alt="{% lang captcha_title = 'Mã chống spam' %}">
													</div>
												</div>
												<div class="col-md-6 form-group">
													<input name="captcha" type="text" class="form-control" placeholder="">
													<a id="reload" title="">
												    	<i class="fa fa-refresh" aria-hidden="true"></i>
												    </a>
												</div>
											</div>
										</div>
										<div class="form-group">
						                    <button type="submit" class="btn btn-default btn-submit">Gửi</button>
						                </div>
									</div>
								</form>
							</div>

							<div class="col-md-6">
								<div class="thanks-for">
									<p>{% lang cart_thanks_for = 'Cám ơn quý khách đã đặt hàng, chúng tôi sẽ liên hệ với bạn ngay!
										- Cam kết chất lượng
									- Giao hàng đúng hạn' %}</p>
									<img src="{{ PUBLIC_ASSETS_URL }}img/img-thanks.jpg">
								</div>
							</div>
						</div>
					</div>
				{% endif %}
				</div><!-- .info-cart -->

            </div>
        </div>
    </section>

</section>
{% endblock body %}

{% block custom_js %}
<script type="text/javascript">
$(document).ready(function(){
	$('.input_product_amount').bootstrapNumber();

	{% if listProduct is empty %}
		swal('{% lang global_notice = "Thông báo" %}', '{% lang cart_empty = "Giỏ hàng rỗng!" %}', 'info');
	{% endif %}
	$("#reload").click(function(){
	    $.get("{{ BASE_URL }}order/captcha", function(data, status){
			$('#img_cap').html(data);
	        // alert("Data: " + data + "\nStatus: " + status);
	    });
	});
});
</script>
{% endblock custom_js %}
