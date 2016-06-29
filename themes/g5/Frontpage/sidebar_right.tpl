<section class="detail-page sidebar-right">
	<ul id="menu-sidebar">
	    <li class="active">
	    	<a href="#tin-tuc" data-toggle="tab">
	    		{{ LANG.t('home_sidebar_news',' TIN TỨC ') }}
	    	</a>
	    </li>
	    <li>
	    	<a href="#khuyen-mai" data-toggle="tab">
	    		{{ LANG.t('home_sidebar_promotion',' KHUYẾN MÃI ') }}
	    	</a>
	    </li>
	</ul>

	<div class="tab-content">
		<div id="tin-tuc" class="tab-pane active">
			<div class="news-sidebar-top">
				{% for news in listNews %}
					{% if loop.first %}
						<div class="image">
							<a href="{{ BASE_URL ~ news.getItemSlug }}">
								<img src="{{ listNewsImgs[news.getId].getImageThumbUrl(251, 148, 2) }}" alt="">
								<div class="content">
									<p>{{ news.getTitle }}</p>
								</div>
							</a>
						</div>
					{% endif %}
				{% endfor %}
			</div>
			<div class="list-item-news" id="sidebar-news">
			{% for news in listNews %}
				<div class="item-news">
					<a href="{{ BASE_URL ~ news.getItemSlug }}">
						<img src="{{ listNewsImgs[news.getId].getImageThumbUrl(60, 45, 2) }}" alt="">
						<h5>{{ news.getTitle }}</h5>
					</a>
				</div>
			{% endfor %}
			</div>
			<div class="see-more-news-sidebar">
				<a href="{{ BASE_URL }}news" title="Xem thêm tin tức">Xem thêm tin tức >></a>
			</div>
		</div>
		<div id="khuyen-mai" class="tab-pane">
			<div class="news-sidebar-top">
			{% for news in listPromotion %}
				{% if loop.first %}
					<div class="image">
						<a href="{{ BASE_URL ~ news.getItemSlug }}">
							<img src="{{ listPromotionImgs[news.getId].getImageThumbUrl(251, 148, 2) }}" alt="">
							<div class="content">
								<p>{{ news.getTitle }}</p>
							</div>
						</a>
					</div>
				{% endif %}
			{% endfor %}
			</div>
			<div class="list-item-news" id="sidebar-news">
				{% for news in listPromotion %}
					<div class="item-news">
						<a href="{{ BASE_URL ~ news.getItemSlug }}">
							<img src="{{ listPromotionImgs[news.getId].getImageThumbUrl(60, 45, 2) }}" alt="">
							<h5>{{ news.getTitle }}</h5>
						</a>
					</div>
				{% endfor %}
			</div>
			<div class="see-more-news-sidebar">
				<a href="{{ BASE_URL }}promotion" title="Xem thêm tin khuyến mãi">Xem thêm tin khuyến mãi >></a>
			</div>
		</div>
	</div><!-- .tab-content -->
</section><!-- #detail-page -->