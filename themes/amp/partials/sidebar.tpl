{% set rightBanners = FILE.get(bannerRightAds) %}
{% if rightBanners is empty %}
	{% set rightBanners = FILE.get(bannerHomeRightAds) %}
{% endif %}
{% if rightBanners is not empty %}
	<div id="right-banner-ads">
	{% for banner in rightBanners  %}
		<div class="item pb-3 mb-3">
			{% if banner.link is not empty %}<a href="{{ banner.link }}">{% endif %}
			<amp-img alt="{{ banner.alt }}" layout="responsive" width="350" height="296" src="{{ banner.getThumbURL(350,296,6) }}"></amp-img>
			<noscript><img alt="{{ banner.alt }}" class="img-fluid" src="{{ banner.getThumbURL(350,296,6) }}" /></noscript>
			{% if banner.link is not empty %}</a>{% endif %}
		</div>
	{% endfor %}
	</div>
{% endif %}
{% if highlightArticles is not empty %}
	<div id="sidebar-articles">
		<h6><span>Bài viết nổi bật</span></h6>
		{% for highlightArticle in highlightArticles %}
		<article>
			<a href="{{ highlightArticle.getItemSlug }}">
				<amp-img layout="responsive" alt="{{ highlightArticle.getTitle }}" src="{{ FILE.getFeatured(highlightArticle).getThumbURL(195,137,6) }}" width="195" height="137"></amp-img>
				<noscript><img class="img-fluid" alt="{{ highlightArticle.getTitle }}" src="{{ FILE.getFeatured(highlightArticle).getThumbURL(195,137,6) }}"></noscript>
			</a>
			<div class="info">
				<strong><a href="{{ highlightArticle.getItemSlug }}">{{ highlightArticle.getTitle }}</a></strong>
				<time datetime="{{ highlightArticle.getPublishedAt }}">{{ highlightArticle.getPublishedAt|date('d/m/Y') }}</time>
			</div>
		</article>
		{% endfor %}
	</div>
{% endif %}
