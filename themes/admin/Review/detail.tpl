<div class="box-body" style="width:900px">
	<div class="col-md-12">
		<div class="row">
			<div class="col-md-4">
				<p>{% lang global_name = 'Tên ' %}: {{ item.getFirstName }}
				</p>
				<p></p>
			</div>
			<div class="col-md-4">
				<p>{% lang global_phone = 'Số đt' %}: {{ item.getPhone }}
				</p>
				<p></p>
			</div>
			<div class="col-md-4">
				<p>{% lang global_email = 'Email ' %}: {{ item.getEmail }}
				</p>
				<p></p>
			</div>
		</div>
		<p>{% lang global_review = 'Đánh giá ' %}:
			{% for i in 1 .. item.getRate %}
				<i data-index="{{ i }}" class="star fa fa-star"></i>
			{% endfor %}
		</p>
		<p>
			{% lang global_content = 'Nội dung: ' %}:
		</p>
		<p>
			{{ item.getComment }}
		</p>

	</div>

</div>
