<div class="col-md-3 col-sm-4 col-xs-6">
	<div class="item-pr">
		<input type="hidden" name="product[]" value="{{item.getId}}">
		<img src="{{file.getImageThumbUrl(100,100)}}">
		<div class="intro">
			<a href="{{BASE_URL}}/{{item.getItemSlug}}"><strong>{{item.getTitle}}</strong></a>
			<p>Giá: {{item.getPrice}}</p>
			<span class="remove btn btn-danger pull-right" id="item.getId" style="color: #fff"><i class="fa fa-trash-o" aria-hidden="true"></i></span>
		</div>
	</div>	
</div>
