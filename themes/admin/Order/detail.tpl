<div class="table-responsive">
	<table class="table table-bordered">
		<thead>
			<tr>
				<th>#</th>
				<th>{% lang global_name = 'Tên' %}</th>
				<th>{% lang global_image = 'Hình ảnh' %}</th>
				<th>{% lang global_sku = 'Mã sản phẩm' %}</th>
				<th>{% lang global_price = 'Giá' %}</th>
				<th style="width: 100px">{% lang global_amount = 'Số lượng' %}</th>
				<th>{% lang global_sum = 'Tổng' %}</th>
			</tr>
		</thead>
		<tbody>
		{% for obj in userOrder.getObjects %}
			<tr>
				<td>{{ obj.item_id }}</td>
				<td>{{ obj.title }}</td>
				<td>
					{% if obj.image %}
						<img src="{{ obj.image }}" alt="{{ obj.title }}" class="img-responsive" style="max-width: 100px">
					{% endif %}
				</td>
				<td>{{ obj.description | raw }}</td>
				<td>{{ obj.price | number_format }} {{ obj.currency }}</td>
				<td>{{ obj.amount }}</td>
				<td>
					<strong>{{ (obj.price * obj.amount) | number_format }}  {{ obj.currency }}</strong>
					</td>
			</tr>
		{% endfor %}
		</tbody>
		<tfoot>
			<tr>
				<td class="success" colspan="6">
					<strong class="pull-right">{% lang order_total_money = 'Tổng tiền' %}</strong>
				</td>
				<td>
					<h3 style="margin:0">
						<span class="label label-danger">{{ userOrder.getOrderTotal | number_format }} VND</span>
					</h3>
				</td>
			</tr>
		</tfoot>
	</table>
</div><!-- .table-responsive -->