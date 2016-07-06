<section class="detail-page sidebar-news">
	<div class="title">
		<h4>Khuyến mãi mới nhất</h4>
	</div>

	<div class="list-news-sidebar">
	{% for newsId,news in listNewsSidebar %}
		<div class="item">
			<a href="{{ BASE_URL ~ news.getItemSlug }}" title="{{ news.getTitle }}">
				<img src="{{ listNewsSidebarImgs[newsId].getImageThumbUrl(135, 90, 2) }}" alt="{{ news.getTitle }}">
				<p>{{ news.getTitle }}</p>
			</a>
		</div>
	{% endfor %}
	</div>
	{#<div class="title">
		<h4>ĐÁNH GIÁ </h4>
	</div>
	<div class="list-news-sidebar">
		<div class="item">
			<a href="#">
				<img src="img/news-sidebar.png" alt="">
				<p>Rò rỉ phiên bản Coolpad Fancy màu vàng gold tại Việt Nam</p>
			</a>
		</div>
	</div>#}
</section><!-- #detail-page -->