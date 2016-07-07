<section class="pro-highlight product">
	<div class="title">
		<h3>{{ LANG.t('pro_highlight',' SẢN PHẨM BÁN CHẠY') }}</h3>
		<p>{{ LANG.t('pro_highlight_desc',' Lựa chọn sản phẩm và chất lượng mang lại giá trị dinh dưỡng cao cho gia đình bạn') }}</p>
	</div>
	<div class="row">
		<div class="owl-carousel owl-theme" id=owl-list-highlight>
			{% for proHighlight in highlight %}
				<div class="col-md-3">
					<div class="item-product">
						<a href="{{ proHighlight.getItemSlug }}">
							<div class="image">
								<img src="{{ listFilesProHigh[proHighlight.getId].getImageThumbUrl(248, 181, 2) }}">
							</div>
						</a>
						<a href="{{ proHighlight.getItemSlug }}">
							<div class="content">
								<h5>{{ proHighlight.getTitle }}</h5>
								<h4>{{ proHighlight.getPrice |number_format }} {{ LANG.t('home_unit',' ₫ / Kg') }}</h4>
							</div>
						</a>
					</div>
				</div>
			{% endfor %}
		</div>
	</div>
</section>
