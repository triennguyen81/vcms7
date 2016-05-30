
<section class="detail-page sidebar-right">
	<ul id="menu-sidebar">
	    <li class="active"><a href="#news-sidebar">{{ LANG.t('home_sidebar_news',' TIN TỨC ') }}</a></li>
	    <li><a href="#promotion">{{ LANG.t('home_sidebar_promotion',' KHUYẾN MÃI ') }}</a></li>
	</ul>
	<div id="news-sidebar">
		<div class="news-sidebar-top">
			<div class="image">
			{% for recentArticles in recentArticles %}
				<a href="{{ BASE_URL }}{{ recentArticles.getItemSlug }}">
					<img src="{{ listFilesArticlenews[recentArticles.getId].getImageThumbUrl(251, 148, 2) }}" alt="">
					<div class="content">
						<p>{{ recentArticles.getTitle }}</p>
					</div>
				</a>
			{% endfor %}
			</div>
		</div>
		<div class="list-item-news" id="sidebar-news">
		{% for recentArticlesNews in recentArticlesNews %}
			<div class="item-news">
				<a href="{{ BASE_URL }}{{ recentArticlesNews.getItemSlug }}">
					<img src="{{ listFilesArticlenewssidebar[recentArticlesNews.getId].getImageThumbUrl(60, 45, 2) }}" alt="">
					<h5>{{ recentArticlesNews.getTitle }}</h5>
				</a>
			</div>
		{% endfor %}
		</div>
		<div class="see-more-news-sidebar">
			<a href="">Xem thêm tin tức >></a>
		</div>
	</div>
	<div id="promotion">
		<div class="news-sidebar-top">
		{% for newsCate in newsCate %}
			<div class="image">
				<a href="{{ BASE_URL }}{{ newsCate.getItemSlug }}">
					<img src="{{ listFilesArticle[newsCate.getId].getImageThumbUrl(251, 148, 2) }}" alt="">
					<div class="content">
						<p>{{ newsCate.getTitle }}</p>
					</div>
				</a>
			</div>
		{% endfor %}
		</div>
		<div class="list-item-news" id="sidebar-news">
			{% for newsCateSidebar in newsCateSidebar %}
				<div class="item-news">
					<a href="{{ BASE_URL }}{{ newsCateSidebar.getItemSlug }}">
						<img src="{{ listFilesArticleSidebar[newsCateSidebar.getId].getImageThumbUrl(60, 45, 2) }}" alt="">
						<h5>{{ newsCateSidebar.getTitle }}</h5>
					</a>
				</div>
			{% endfor %}
		</div>
		<div class="see-more-news-sidebar">
			<a href="">{{ LANG.t('see_more_news',' Xem thêm tin tức >> ') }}</a>
		</div>
	</div>
</section><!-- #detail-page -->