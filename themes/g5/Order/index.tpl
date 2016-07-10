{% extends 'layout.tpl' %}

{% block custom_css %}
<style type="text/css">

</style>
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
                <h1 class="pull-left">{% lang order_page_title = 'Xác nhận đơn hàng' %}</h1>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
				{% if errorMsgs %}
					<div class="alert alert-danger">
					{% for err in errorMsgs %}
						<p>{{ err }}</p>
					{% endfor %}
					</div>
				{% endif %}

				<form method="post" style="margin: 20px 0">

				<div class="title-order-bill">
					<h3>{% lang order_product_info = 'Thông tin sản phẩm' %}</h3>
					<img src="{{ PUBLIC_ASSETS_URL }}img/border-bill-order.png" alt="">
				</div>

				<div class="info-cart">
					<table class="table table-bordered">
						<thead>
							<tr>
								<th>Hình minh họa</th>
								<th>Tên sản phẩm</th>
								<th style="width: 150px">Số lượng</th>
								<th>Đơn giá</th>
								<th>Tổng cộng</th>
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
								<td><strong>{{ cart[productId] }}</strong></td>
								<td>
									<span class="text-danger">{{ product.getPrice | number_format }} VND</span>
								</td>
								<td>
									<span class="text-danger">{{ (product.getPrice * cart[productId]) | number_format }} VND</span>
								</td>
							</tr>
						{% endfor %}
						</tbody>
					</table>

					<div class="price-cart">
						<div class="total-cart pull-right">
							<h3>
								<span class="label label-primary">{{ cartTotalPrice | number_format }} VND</span>
							</h3>
						</div>

						<div class="clearfix"></div>
					</div><!-- .price-cart -->

					<div class="title-order-bill">
						<h3>{% lang order_receiver_info = 'Thông tin người nhận' %}</h3>
					</div>
					<div class="row">
						<div class="form-info-order col-md-6">
							<div class="form-group">
								<label class="control-label">{% lang global_name = 'Tên' %} <strong class="text-danger">*</strong></label>
							    <input name="receiver_name" type="text" class="form-control" value="{{ REQUEST.post('receiver_name') ? REQUEST.post('receiver_name') : userLogined.getName }}">
							</div>
							<div class="form-group">
								<label class="control-label">{% lang global_phone = 'Số điện thoại' %} <strong class="text-danger">*</strong></label>
							    <input name="receiver_phone" type="text" class="form-control" value="{{ REQUEST.post('receiver_phone') ? REQUEST.post('receiver_phone') : userLogined.getPhone }}">
							</div>
							<div class="form-group">
								<label class="control-label">{% lang global_email = 'Email' %} <strong class="text-danger">*</strong></label>
							    <input name="receiver_email" type="text" class="form-control" value="{{ REQUEST.post('receiver_email') ? REQUEST.post('receiver_email') : userLogined.getEmail }}">
							</div>
							<div class="form-group">
								<label class="control-label">{% lang global_address = 'Địa chỉ' %} <strong class="text-danger">*</strong></label>
							    <input name="receiver_address" type="text" class="form-control" value="{{ REQUEST.post('receiver_address') ? REQUEST.post('receiver_address') : userLogined.getAddress }}">
							</div>
							<div class="form-group">
								<label class="control-label">Mã chống spam <strong class="text-danger">*</strong></label>
								<div class="input-group">
									<input name="captcha" type="text" class="form-control" placeholder="">
									<span class="input-group-btn">
										<a id="reload" class="btn btn-warning" title="Tải lại mã khác">
									    	<i class="fa fa-refresh"></i>
									    </a>
									</span>
								</div>
							</div>
							<div class="form-group">
						    	<div id="img_cap" class="thumbnail">
									<img src="{{ captchaOrder }}" alt="{% lang captcha_title = 'Mã chống spam' %}" class="img-responsive">
								</div>
							</div>
							<div class="form-group">
			                    <button type="submit" class="btn btn-primary">Xác nhận</button>
			                </div>
						</div><!-- .form-info-order -->
					</div>
				</div><!-- .info-cart -->
				</form>
			</div><!-- .col-md-12 -->
        </div><!-- .row -->
    </section><!-- .container -->
</section><!-- #cart-page -->
{% endblock body %}

{% block custom_js %}
<script type="text/javascript">
$(document).ready(function(){
	$("#reload").click(function(){
	    $.get("{{ BASE_URL }}order/captcha", function(data, status){
			$('#img_cap').html(data);
	        // alert("Data: " + data + "\nStatus: " + status);
	    });
	});
});
</script>
{% endblock custom_js %}