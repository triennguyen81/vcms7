<style type="text/css">
/*.order-info {
	margin-bottom: 20px;
}*/
.order-info h5,
.more-info h5 {
	padding: 5px;
}
.order-info dt {
	width: 75px !important;
}
.order-info dd {
	margin-left: 95px !important;
}
.order-type .label {
	font-size: 13px;
}
</style>
<div class="table-responsive">
	<div class="row">
		<div class="col-md-6 order-type">
			<label class="col-sm-4 control-label">{% lang order_status = 'Tình trạng đơn hàng' %}: </label>
			<div class="col-sm-6">
				{% set orderStatuses = constant("VSOrderStatus::STATUS") %}
				<select data-id="{{ order.getId }}" class="vs-select order-status form-control">
					{% for value,status in orderStatuses %}
					<option value="{{ value }}"
					{% if order.getStatus == value %} selected{% endif %}
					{% if value < constant('VSOrderStatus::DELIVERY') or order.getStatus == constant('VSOrderStatus::CHECKING_OUT') %} disabled{% endif %}>
					{{ LANG.t('order_status_'~value,status) }}</option>
					{% endfor %}
				</select>
			</div>
		</div>
		{% if SETTING.s('order_admin_detail_view_payment_method', 1)==1 %}
		<div class="col-md-6 order-type">
			<label>{% lang order_payment_method = 'Phương thức thanh toán' %}: </label>
			<span class="label label-info">{{ order.paymentType }}</span>
		</div>
		{% endif %}
	</div>
	<div class="row">
		<div class="order-info col-md-4">
			<h5 class="bg-aqua-active">{% lang order_user_info = 'Người đặt hàng' %}</h5>
			<dl class="dl-horizontal">
				<dt>{% lang order_name = 'Họ tên' %}:</dt><dd>{{ order.getName }}</dd>
				<dt>Email:</dt><dd>{{ order.getEmail }}</dd>
				<dt>{% lang order_phone = 'Điện thoại' %}:</dt><dd>{{ order.getPhone }}</dd>
				<dt>{% lang order_address = 'Địa chỉ' %}:</dt><dd>{{ order.getAddress }}</dd>
			</dl>
		</div>
		{% if SETTING.s('order_admin_show_receiver_info', 1) %}
		<div class="order-info col-md-4">
			<h5 class="bg-aqua-active">{% lang order_receiver_info = 'Người nhận hàng' %}</h5>
			<dl class="dl-horizontal">
				<dt>{% lang order_name = 'Họ tên' %}:</dt><dd>{{ order.getReceiverName }}</dd>
				<dt>Email:</dt><dd>{{ order.getReceiverEmail }}</dd>
				<dt>{% lang order_phone = 'Điện thoại' %}:</dt><dd>{{ order.getReceiverPhone }}</dd>
				<dt>{% lang order_address = 'Địa chỉ' %}:</dt><dd>{{ order.getReceiverAddress }}</dd>
			</dl>
		</div>
		{% endif %}
		{% if SETTING.s('order_admin_show_billing_info', 1) %}
		<div class="order-info col-md-4">
			<h5 class="bg-aqua-active">{% lang order_billing_info = 'Thông tin thanh toán' %}</h5>
			<dl class="dl-horizontal">
				<dt>{% lang order_name = 'Họ tên' %}:</dt><dd>{{ order.getBillingName }}</dd>
				<dt>Email:</dt><dd>{{ order.getBillingEmail }}</dd>
				<dt>{% lang order_phone = 'Điện thoại' %}:</dt><dd>{{ order.getBillingPhone }}</dd>
				<dt>{% lang order_address = 'Địa chỉ' %}:</dt><dd>{{ order.getBillingAddress }}</dd>
			</dl>
		</div>
		{% endif %}
	</div>
	<table class="table table-bordered">
		<thead>
			<tr>
				<th>#</th>
				<th>{% lang global_name = 'Tên/Mã SP' %}</th>
				<th>{% lang global_image = 'Hình ảnh' %}</th>
				<th>{% lang global_description = 'Mô tả sản phẩm' %}</th>
				<th>{% lang global_price = 'Giá bán' %}</th>
				<th>{% lang global_sell_price = 'Giảm còn' %}</th>
				<th style="width: 100px">{% lang global_amount = 'Số lượng' %}</th>
				<th>{% lang global_sum = 'Tổng' %}</th>
			</tr>
		</thead>
		<tbody>
		{% for item in order.items %}
			{% if item.isConfigurable %}
				{% for subItem in item.items %}
				<tr>
					<td>{{ item.getProductId }}</td>
					<td>{{ item.getTitle }}
						<p class="help-block">{{ subItem.getSku }}</p>
					</td>
					<td>
						{% if item.getImage %}
							<img src="{{ constant("VS_UPLOAD_URL") }}orders/{{ item.getImage }}" alt="{{ item.title }}" class="img-responsive" style="max-width: 100px">
						{% endif %}
					</td>
					<td>{{ subItem.getDescription | raw }}</td>
					<td style="text-align:right;">{{ subItem.getPrice | number_format }} {% lang global_currency = 'VNĐ' %}</td>
					<td>{{ subItem.getQuantity }}</td>
					<td style="text-align:right;"><strong>{{ subItem.total|number_format }} {% lang global_currency = 'VNĐ' %}</strong></td>
				</tr>
				{% endfor %}
			{% else %}
			<tr>
				<td>{{ item.getProductId }}</td>
				<td>{{ item.getTitle }}
					<p class="help-block">{{ item.getSku }}</p>
				</td>
				<td>
					{% if item.getImage %}
						<img src="{{ constant("VS_UPLOAD_URL") }}orders/{{ item.getImage }}" alt="{{ item.title }}" class="img-responsive" style="max-width: 100px">
					{% endif %}
				</td>
				<td>{{ item.getDescription | raw }}</td>
				<td style="text-align:right;">
					{{ item.getPrice|number_format }} {% lang global_currency = 'VNĐ' %}
					<p class="text-blue">
					{% for discountNote in item.discountNote.items %}
						{{ discountNote }}{{ not loop.last?'<br>' }}
					{% endfor %}
					</p>
				</td>
				<td style="text-align:right;">
					{{ item.getSellPrice|number_format }} {% lang global_currency = 'VNĐ' %}
				</td>
				<td>{{ item.getQuantity }}</td>
				<td style="text-align:right;">
					<strong>
						{{ (item.total ? item.total : ((item.getSellPrice ? item.getSellPrice : item.getPrice)*item.getQuantity))|number_format }} {% lang global_currency = 'VNĐ' %}
					</strong>
				</td>
			</tr>
			{% endif %}
		{% endfor %}
		</tbody>
		<tfoot>
		{% if SETTING.s('order_admin_detail_view_shipping', 1) %}
			<tr>
				<td colspan="6">
					<strong class="pull-right">{% lang order_shipping_fee = 'Phí vận chuyển' %}</strong>
				</td>
				<td>
					<h3 style="margin:0">
						<span class="label label-danger">{{ order.getShippingFee | number_format }} VND</span>
					</h3>
				</td>
			</tr>
		{% endif %}
			<tr>
				<td class="success" colspan="6">
					<strong class="pull-right">{% lang order_total_money = 'Tổng tiền' %}</strong>
				</td>
				<td>
					<h3 style="margin:0">
						{% set shippingFee = 0 %}
						{% if order.getShippingFee > 0 %}{% set shippingFee = order.getShippingFee %}{% endif %}
						<span class="label label-danger">{{ (order.getTotal+shippingFee)|number_format }} VND</span>
					</h3>
				</td>
			</tr>
		</tfoot>
	</table>
	{% if SETTING.s('order_admin_detail_view_additional_info', 0) %}
	<div class="row">
		<div class="col-md-12 more-info">
			<h5 class="bg-green">{% lang order_additional_info = 'Thông tin thêm' %}</h5>
			<dl class="dl-horizontal">
				{% if SETTING.s('order_admin_detail_view_invoice_info',0)==1 and order.getNeedInvoice==1 %}
				<dt>{% lang order_need_invoice = 'Yêu cầu xuất hoá đơn' %}:</dt><dd>{% if order.getNeedInvoice==1 %}{% lang global_yes = 'Có' %}{% else%}{% lang global_no = 'Không' %}{% endif %}</dd>
				<dt>{% lang order_company_name = 'Tên công ty' %}:</dt><dd>{{ order.getCompanyName }}</dd>
				<dt>{% lang order_company_address = 'Địa chỉ công ty' %}:</dt><dd>{{ order.getCompanyAddress }}</dd>
				<dt>{% lang order_company_tax_code = 'Mã số thuế' %}:</dt><dd>{{ order.getCompanyTaxCode }}</dd>
				{% endif %}
				{% if order.getNote is not empty %}<dt>{% lang order_note = 'Ghi chú' %}:</dt><dd>{{ order.getNote }}</dd>{% endif %}
			</dl>
		</div>
	</div>
	{% endif %}
</div><!-- .table-responsive -->
<script>
$vsAdmin.initSelect();
</script>
