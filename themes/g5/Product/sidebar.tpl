<section class="detail-page sidebar-pro-detail-right">
	<div class="title">
		<h4>HỖ TRỢ MUA HÀNG </h4>
	</div>
	<div class="content-sidebar-pro-detail">
		<ul>
		{% for supportonlineId,supportonline in listSupportonline %}
			<p>{{ supportonline.getName }}</p>
			{% if supportonline.getPhone %}
				<li><a href="tel:{{ supportonline.getPhone }}"><img src="{{ PUBLIC_ASSETS_URL }}img/call.png" alt=""></a></li>
			{% endif %}
			{% if supportonline.getYahoo %}
				<li><a href="ymsgr:SendIM?{{ supportonline.getYahoo }}"><img src="{{ PUBLIC_ASSETS_URL }}img/yh.png" alt=""></a></li>
			{% endif %}
			{% if supportonline.getSkype %}
				<li><a href="skype:{{ supportonline.getSkype }}?chat"><img src="{{ PUBLIC_ASSETS_URL }}img/skype.png" alt=""></a></li>
			{% endif %}
			{% if supportonline.getZalo %}
				<li><a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/zalo.png" alt=""></a></li>
			{% endif %}
			{% if supportonline.getViber %}
				<li><a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/viber.png" alt=""></a></li>
			{% endif %}
		{% endfor %}
		</ul>
	</div>
	<div class="title">
		<h4>SẢN PHẨM CÙNG LOẠI</h4>
	</div>
	<div class="pro-concern">
		{% for productId,product in relatedProducts%}
			<div class="item-pro-concern">
				<a href="{{ BASE_URL ~ product.getItemSlug }}" title="{{ product.getTitle }}">
					<img src="{{ listFiles[productId].getImageThumbUrl(240, 215) }}" alt="{{ product.getTitle }}">
				</a>
				<p>
					<a href="{{ BASE_URL ~ product.getItemSlug }}" title="{{ product.getTitle }}">
						{{ product.getTitle }}
					</a>
				</p>
				<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
				{% if product.getDiscountPrice %}
					<h4>
						{{ product.getDiscountPrice | number_format }} {{ LANG.t('product_unit','đ') }}
						<span>{{ product.getPrice | number_format }} {{ LANG.t('product_unit','đ') }}</span>
					</h4>
				{% else %}
					<h4>{{ product.getPrice | number_format }} {{ LANG.t('product_unit','đ') }}</h4>
				{% endif %}
			</div>
		{% endfor %}
	</div>
</section><!-- #detail-page -->