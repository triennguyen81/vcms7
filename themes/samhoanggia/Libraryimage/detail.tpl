{% extends 'layout.tpl' %}

{% block body %}
<section id="page-header" class="detail-page">
	<div class="main-product">
		<div class="banner-page">
			<img src="{{ PUBLIC_ASSETS_URL }}img/banner-page.png" alt="{% lang libraryVideo_page_title = 'Thư viện video' %}">
			<div class="title-banner-page">
				<h3>{{ data.getTitle }}</h3>
			</div>
		</div>
		<div class="main-content-product">
			<section class="container">
				<section id="breadcrumb">
					<ul class="breadcrumb">
						<li>
							<a href="{{ BASE_URL }}" title="{% lang home_page_link_title = 'Trang chủ' %}">
								<i style="font-size:18px" class="fa fa-home"></i>
							</a>
						</li>
						<li>Thư viện</li>
						<li>
							<a href="{{ MODULE_URL }}" title="{% lang libraryVideo_page_title = 'Thư viện video' %}">
								{% lang libraryImage_page_title = 'Thư viện hình ảnh' %}
							</a>
						</li>
					</ul>
					<div class="clearfix"></div>
				</section><!-- #breadcrumb -->

				<div class="plugins-social">
					<!-- Go to www.addthis.com/dashboard to customize your tools -->
					<script type="text/javascript" src="//s7.addthis.com/js/300/addthis_widget.js#pubid=ra-56fcd4647fbd1d24"></script>

					<!-- Go to www.addthis.com/dashboard to customize your tools -->
					<div class="addthis_native_toolbox"></div>
				</div>
				<div class="main-news">
					<div class="library-detail">
						<div class="col-md-8 col-md-offset-2">
							<div id="gallery">
							{% for img in listArticleFiles%}
								<img src="{{ img.getImageUrl }}" alt="{{ img.getData('alt') }}">
							{% endfor %}
							</div><!-- #gallery -->
						</div>
					</div>
				</div>
			</section>
		</div>
	</div>
</section><!-- #page-header -->
{% endblock body %}
{% block custom_js %}
<script type="text/javascript">
$(document).ready(function() {
	$('#gallery').fotorama({
		nav : 'thumbs',
		width: '100%',
		fit : 'contain',
		minheight: '170',
		maxheight: '500',
        ratio: 16/9,
        thumbwidth : 210,
        thumbheight:120,
        thumbmargin :10,
        thumbborderwidth :2,
        allowfullscreen: true,
	});
});
</script>
{% endblock custom_js %}
