{%if listProduct %}
	<div class="codes">
		<label>{% lang promotion_list_code='Danh sách mã'%}</label>
		<table  class="table">
			<thead>
				<tr>
					<th>{% lang promotion_stt_code='STT'%}</th>
					<th>{% lang promotion_product_code='Tên sản phẩm'%}</th>
					<th>{% lang promotion_codes='Mã khuyến mãi'%}</th>
				</tr>			
			</thead>
			<tbody>
				{%if not edit%}
					{%for key,co in codes%}
						<tr><td>{{loop.index}}</td><td>{{listProduct[key].getTitle}}</td><td>{{co}}</td></tr>
					{%endfor%}
				{% else %}
					{%for key,co in listCode%}
						<tr><td>{{loop.index}}</td><td>{{listProduct[key].getTitle}}</td><td>{{co.getTitle}}</td></tr>
					{%endfor%}
				{%endif%}
			</tbody>
		</table>		
	</div>
{% else %}
	<div class="codes">
		<label>{% lang promotion_list_code='Danh sách mã'%}</label>
		<table  class="table">
			<thead>
				<tr>
					<th>{% lang promotion_stt_code='STT'%}</th>
					<th>{% lang promotion_codes='Mã khuyến mãi'%}</th>
				</tr>			
			</thead>
			<tbody>
				{%if not edit%}
					{%for co in codes%}
						<tr><td>{{loop.index}}</td><td>{{co}}</td></tr>
					{%endfor%}
				{%endif%}
				{%if edit%}
					{%for co in listCode%}
						<tr><td>{{loop.index}}</td><td>{{co.getTitle}}</td></tr>
					{%endfor%}
				{%endif%}
			</tbody>
		</table>		
	</div>
{% endif %}	