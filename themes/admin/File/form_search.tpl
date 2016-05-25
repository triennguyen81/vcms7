<div class="input-group">
	<input name="kw" class="form-control" placeholder="{% lang global_search_keyword 'Nhập từ khóa tìm kiếm ...' %}" value="{{ REQUEST.post('kw') }}" />
	<span class="input-group-btn">
		<button class="btn btn-default"><i class="fa fa-search"></i></button>
	</span>
</div>