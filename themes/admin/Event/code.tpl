	<div class="codes">
		<label>{% lang event_list_code='Danh sách mã'%}</label>
		<table  class="table">
			<thead>
				<tr>
					<th>{% lang event_stt_code='STT'%}</th>
					<th>{% lang event_codes='Mã khuyến mãi'%}</th>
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
	