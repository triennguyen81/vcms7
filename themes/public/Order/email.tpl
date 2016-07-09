<h2>Xác nhận đơn hàng từ website <em>{{ BASE_URL }}</em></h2>

<h4 style="color:#066e39;margin-bottom:5px">Thông tin người nhận</h4>
<table style="width:100%;border-top:1px solid #bbb;border-spacing:0;margin-bottom:20px">
	<tr>
		<td style="padding:5px 0;border-top:1px solid #bbb;">Họ và tên:</td>
		<td style="padding:5px 0;border-top:1px solid #bbb;">{{ data.receiver_name }}</td>
	</tr>
	<tr>
		<td style="padding:5px 0;border-top:1px solid #bbb;">Số điện thoại:</td>
		<td style="padding:5px 0;border-top:1px solid #bbb;">{{ data.receiver_phone }}</td>
	</tr>
	<tr>
		<td style="padding:5px 0;border-top:1px solid #bbb;">Email:</td>
		<td style="padding:5px 0;border-top:1px solid #bbb;">{{ data.receiver_email }}</td>
	</tr>
	<tr>
		<td style="padding:5px 0;border-top:1px solid #bbb;">Địa chỉ:</td>
		<td style="padding:5px 0;border-top:1px solid #bbb;">{{ data.receiver_address }}</td>
	</tr>
</table>

<h4 style="color: #066e39;margin-bottom:5px;">Danh sách sản phẩm</h4>
<table style="width:100%;border-top:1px solid #bbb;border-spacing:0;">
<thead>
	<tr>
		<th style="padding:5px 0;border-top:1px solid #bbb;">Mã</th>
		<th style="padding:5px 0;border-top:1px solid #bbb;">Tên</th>
		<th style="padding:5px 0;border-top:1px solid #bbb;">Hình ảnh</th>
		<th style="padding:5px 0;border-top:1px solid #bbb;">Số lượng</th>
		<th style="padding:5px 0;border-top:1px solid #bbb;">Đơn giá</th>
		<th style="padding:5px 0;border-top:1px solid #bbb;">Thành tiền</th>
	</tr>
</thead>
<tbody>
{% for productId,product in listProduct %}
	<tr>
		<td style="padding:5px 0;border-top:1px solid #bbb;">{{ product.getCode }}</td>
		<td style="padding:5px 0;border-top:1px solid #bbb;">
			<a href="{{ BASE_URL . product.getItemSlug }}" title="{{ product.getTitle }}">
				{{ product.getTitle }}
			</a>
		</td>
		<td style="padding:5px 0;border-top:1px solid #bbb;">
			<a href="{{ BASE_URL . product.getItemSlug }}" title="{{ product.getTitle }}">
				<img src="{{ listProductImgs[productId].getImageUrl(1) }}" alt="{{ product.getTitle }}" style="max-width: 150px;">
			</a>
		</td>
		<td style="padding:5px 0;border-top:1px solid #bbb;">{{ cart[productId] }}</td>
		<td style="padding:5px 0;border-top:1px solid #bbb;">
			<p>{{ product.getPrice | number_format }} {{ SETTING.s('currency_main', 'VND') }}</p>
		</td>
		<td style="padding:5px 0;border-top:1px solid #bbb;">
			<p>{{ (product.getPrice * cart[productId]) | number_format }} {{ SETTING.s('currency_main', 'VND') }}</p>
		</td>
	</tr>
{% endfor %}
</tbody>
<tfoot>
	<tr>
		<td style="padding:5px 0;border-top:1px solid #bbb;" colspan="4"></td>
		<td style="padding:5px 0;border-top:1px solid #bbb;">Tổng tiền</td>
		<td style="padding:5px 0;border-top:1px solid #bbb;"><strong style="color:red">{{ cartTotalPrice | number_format }} {{ SETTING.s('currency_main', 'VND') }}</strong></td>
	</tr>
</tfoot>
</table>