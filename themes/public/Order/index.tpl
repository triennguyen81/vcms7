{% extends 'layout.tpl' %}

{% block custom_css %}
<style type="text/css">

</style>
{% endblock custom_css %}

{% block body %}
<section class="container">
	<div class="check-out">
		<h1>{% lang order_page_title = 'Xác nhận đơn hàng' %}</h1>
		{% if listProduct is not empty %}
			<div class="panel panel-default">
				<div class="panel-heading">
					<h3>{% lang order_product_info = 'Thông tin sản phẩm' %}</h3>
				</div>
				<div class="panel-body">
					<div class="table-responsive">
						<table class="table table-bordered">
						<thead>
							<tr>
								<th>{% lang order_item = 'Sản phẩm' %}</th>
								<th>{% lang order_amount = 'Số lượng' %}</th>
								<th>{% lang order_price = 'Đơn giá' %}</th>
								<th>{% lang order_sub_total = 'Tổng' %}</th>
							</tr>
						</thead>
						<tbody>
						{% for productId,product in listProduct %}
							<tr>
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
								<td><strong>{{ cart[productId] }}</strong></td>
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
							<a class="btn btn-warning" href="{{ BASE_URL }}cart" title="{% lang order_checkout = 'Thanh toán đơn hàng' %}">
								<i class="fa fa-shopping-cart" aria-hidden="true"></i>
								<span>{% lang order_return_cate = 'Cập nhật giỏ hàng' %}</span>
							</a>
						</div>
						<div class="pull-right">
							<h3>
								{% lang cart_total_price = 'Tổng tiền' %}: <span class="label label-primary">{{ cartTotalPrice | number_format }}{% lang global_currency_default = 'đ' %}</span>
							</h3>
						</div>
					</div>
				</div><!-- .panel-body -->
			</div><!-- .panel.panel-default -->

			{% if errorMsgs %}
				<div class="alert alert-danger">
				{% for err in errorMsgs %}
					<p>{{ err }}</p>
				{% endfor %}
				</div>
			{% endif %}

			<form method="post" class="form-horizontal">
			<div class="panel panel-default">
				<div class="panel-heading">
					<h3>{% lang order_receiver_info = 'Thông tin người nhận' %}</h3>
				</div>
				<div class="panel-body">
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
					<div class="form-group">
						<label class="col-sm-4 control-label">{% lang captcha_title = 'Mã chống spam' %}</label>
				    	<div id="img_cap" class="col-sm-8">
							<img src="{{ captchaOrder }}" alt="{% lang captcha_title = 'Mã chống spam' %}">
						</div>
					</div>
					<div class="form-group">
						<label class="col-sm-4 control-label"></label>
						<div class="col-sm-8">
							<input name="captcha" type="text" class="form-control" placeholder="">
							<a id="reload" title="">
						    	<img src="{{ PUBLIC_ASSETS_URL }}img/reload.png" alt="Tải lại mã khác">
						    </a>
						</div>
					</div>
					<div class="form-group">
						<label class="col-sm-4 control-label"></label>
						<div class="col-sm-8">
	                    	<button type="submit" class="btn btn-primary">Xác nhận</button>
	                   	</div>
	                </div>
				</div><!-- .pane-body -->
			</div><!-- .panel.panel-default -->
			</form>
		{% endif %}
	</div><!-- .check-out -->
</section><!-- .container -->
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