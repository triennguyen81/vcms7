{% extends 'layout.tpl' %}

{% block custom_css %}
<style type="text/css">

</style>
{% endblock custom_css %}

{% block body %}
<section class="detail-page bill-order">
	<div class="main-home">
		<div class="banner-page">
			<img src="{{ PUBLIC_ASSETS_URL }}img/banner-page.png" alt="">
			<div class="title-banner-page">
				<h3>{% lang order_page_title = 'Xác nhận đơn hàng' %}</h3>
			</div>
		</div>
		<section class="container">
			{% include 'partials/breadcrumb.tpl' %}

			{% if errorMsgs %}
				<div class="alert alert-danger">
				{% for err in errorMsgs %}
					<p>{{ err }}</p>
				{% endfor %}
				</div>
			{% endif %}

			<form method="post">
			<div class="title-order-bill">
				<h3>{% lang order_receiver_info = 'form thông tin đặt hàng' %}</h3>
				<img src="{{ PUBLIC_ASSETS_URL }}img/border-bill-order.png" alt="">
			</div>
			<div class="form-info-order">
				<div class="form-group">
					<label class="col-sm-4 control-label">{% lang global_name = 'Tên' %} <strong class="text-danger">*</strong></label>
				    <div class="col-sm-8">
				    	<input name="receiver_name" type="text" class="form-control" value="{{ REQUEST.post('receiver_name') ? REQUEST.post('receiver_name') : userLogined.getName }}">
				    </div>
				</div>
				<div class="form-group">
					<label class="col-sm-4 control-label">{% lang global_phone = 'Số điện thoại' %} <strong class="text-danger">*</strong></label>
				    <div class="col-sm-8">
				    	<input name="receiver_phone" type="text" class="form-control" value="{{ REQUEST.post('receiver_phone') ? REQUEST.post('receiver_phone') : userLogined.getPhone }}">
				    </div>
				</div>
				<div class="form-group">
					<label class="col-sm-4 control-label">{% lang global_email = 'Email' %} <strong class="text-danger">*</strong></label>
				    <div class="col-sm-8">
				    	<input name="receiver_email" type="text" class="form-control" value="{{ REQUEST.post('receiver_email') ? REQUEST.post('receiver_email') : userLogined.getEmail }}">
				    </div>
				</div>
				<div class="form-group">
					<label class="col-sm-4 control-label">{% lang global_address = 'Địa chỉ' %} <strong class="text-danger">*</strong></label>
				    <div class="col-sm-8">
				    	<input name="receiver_address" type="text" class="form-control" value="{{ REQUEST.post('receiver_address') ? REQUEST.post('receiver_address') : userLogined.getAddress }}">
				    </div>
				</div>
			</div><!-- .form-info-order -->

			<div class="title-order-bill">
				<h3>{% lang order_product_info = 'Thông tin sản phẩm' %}</h3>
				<img src="{{ PUBLIC_ASSETS_URL }}img/border-bill-order.png" alt="">
			</div>

			<div class="info-cart">
				<table class="table table-bordered">
					<thead>
						<tr>
							<th>
								<p>Tên</p>
							</th>
							<th><p>Mã sản phẩm</p></th>
							<th><p>Số lượng</p></th>
							<th><p>Đơn giá</p></th>
							<th><p>Thành tiền</p></th>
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
							<td>{{ cart[productId] }}</td>
							<td>
								<p>{{ product.getPrice | number_format }} {{ SETTING.s('currency_main', 'VND') }}</p>
							</td>
							<td>
								<p>{{ (product.getPrice * cart[productId]) | number_format }} {{ SETTING.s('currency_main', 'VND') }}</p>
							</td>
						</tr>
					{% endfor %}
					</tbody>
				</table>

				<div class="price-cart">
					<div class="total-cart">
						<p>{% lang cart_total_price = 'Tổng tiền' %}</p>
						<div class="price-total">
							<h3>{{ cartTotalPrice | number_format }} {{ SETTING.s('currency_main', 'VND') }}</h3>
						</div>
					</div>
				</div><!-- .price-cart -->

				<div class="title-order-bill">
					<h3>HÌNH THỨC  THANH TOÁN</h3>
					<img src="{{ PUBLIC_ASSETS_URL }}img/border-bill-order.png" alt="">
				</div>

				<div class="collapse-order-buy">
					<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
						{% for cot in listCheckoutType %}
						<div class="panel panel-default">
						    <div class="panel-heading" role="tab" id="heading-{{ cot.getId }}">
						      	<h4 class="panel-title">
							        <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse-{{ cot.getId }}" aria-expanded="false" aria-controls="collapse-{{ cot.getId }}">
							          	{{ cot.getTitle }}
							        </a>
						      	</h4>
						    </div>
						    <div id="collapse-{{ cot.getId }}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading-{{ cot.getId }}">
						    	<div class="panel-body">
							        {{ cot.getContent | raw }}
						    	</div>
						    </div>
						</div><!-- .panel.panel-default -->
						{% endfor %}
					</div><!-- #accordion -->
				</div><!-- .collapse-order-buy -->

				<div class="capcha">
					<h4>{% lang captcha_title = 'Mã chống spam' %}</h4>
					<div class="form-capcha">
						<div class="form-group">
					    	<div id="img_cap">
								<img src="{{ captchaOrder }}" alt="{% lang captcha_title = 'Mã chống spam' %}">
							</div>
						</div>
						<div class="form-group">
							<input name="captcha" type="text" class="form-control" placeholder="">
							<a id="reload" title="">
						    	<img src="{{ PUBLIC_ASSETS_URL }}img/reload.png" alt="Tải lại mã khác">
						    </a>
						</div>
					</div>
					<h4>Quy định và điều khoản mua hàng <span>*</span></h4>
					<p>Trước khi đặt hàng, xin quý khách vui lòng đọc kỹ <span>nội dung quy định và điều khoản mua hàng</span> của chúng tôi</p>
					<h6>* Thông tin bắt buộc</h6>
					<div class="form-group">
	                    <button type="submit" class="btn btn-default">Xác nhận</button>
	                </div>
				</div>
			</div><!-- .info-cart -->
			</form>
		</section><!-- .container -->
	</div>
</section><!-- #detail-page -->
{% endblock body %}

{% block custom_js %}
<script type="text/javascript">
$(document).ready(function(){
	$("#reload").click(function(){
	    $.get("{{ BASE_URL }}contact/captcha", function(data, status){
			$('#img_cap').html(data);
	        // alert("Data: " + data + "\nStatus: " + status);
	    });
	});
});
</script>
{% endblock custom_js %}