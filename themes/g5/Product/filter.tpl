<div class="title-sidebar-product">
	<h4>TÌM THEO</h4>
	<ul>
	{% for cate in cateProductChildren %}
		<li>
			<a href="{{ BASE_URL ~ cate.getItemSlug }}" title="{{ cate.getTitle }}">
	            <i class="fa fa-angle-right" aria-hidden="true"></i> {{ cate.getTitle }} ({{ cate.totalProduct }})
	        </a>
		</li>
	{% endfor %}
	</ul>
</div>
<div class="title-sidebar-product">
	<h4>TÌM HIỂU THÊM</h4>
	<ul>
	{% for filter in listFilter %}
		<li>
			<div class="checkbox">
			    <label>
			      	<input type="checkbox" value=""> {{ filter.getTitle }} ({{ filter.totalProduct }})
			    </label>
		  	</div>
		</li>
	{% endfor %}
	</ul>
</div>
<div class="title-sidebar-product">
	<h4>THƯƠNG HIỆU</h4>
	<ul id="select-checkbox">
	{% for brand in listBrand %}
		<li>
			<div class="checkbox">
			    <label>
			      	<input type="checkbox" value=""> {{ brand.getTitle }} ({{ brand.totalProduct }})
			    </label>
		  	</div>
		</li>
	{% endfor %}
	</ul>
</div>
<div class="title-sidebar-product">
	<h4>TÌM THEO GIÁ (VNĐ)</h4>
	<ul>
		<div class="col-sm-5">
			<input type="text" class="form-control"  placeholder="1000">
		</div>
		<div class="col-sm-5">
			<input type="text" class="form-control"  placeholder="10000">
		</div>
		<div class="col-sm-2">
			<a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/select-price.png" alt=""></a>
		</div>
	</ul>
</div>