{% extends 'layout.tpl' %}

{% block custom_css %}
<style type="text/css">
.clip-each, .clip-each:after {
    -webkit-clip-path: polygon(15% 15%, 50% 0, 85% 15%, 100% 50%, 85% 85%, 50% 100%, 15% 85%, 0 50%);
    clip-path: polygon(15% 15%, 50% 0, 85% 15%, 100% 50%, 85% 85%, 50% 100%, 15% 85%, 0 50%);
    clip-path: url("#octagon-clip");
}
</style>
{% endblock custom_css %}

{% block breadcrumb %}
{% endblock %}

{% block body %}
<section id="main-home">
		<div class="banner-slider" id="slider">
			<div class="swiper-container">
                <div class="swiper-wrapper">
                {% for banner in banners %}
					<div class="swiper-slide">
                        <img src="{{ banner.getImageUrl }}">
                        <div class="content-banner">
                        	<h2>{{ banner.getData('title') | raw }}</h2>
                        </div>
                    </div>
			    {% endfor %}
                </div>
                <!-- Add Pagination -->
                <!-- Add Arrows -->
                <div class="swiper-button-next swiper-button-white"></div>
                <div class="swiper-button-prev swiper-button-white"></div>
            </div>
		</div>
	<div class="about-us">
		<section class="container">
			<div class="main-about-home">
				<h3>{{ LANG.t('home_title_about',' GIỚI THIỆU VỀ Sâm Hoàng Gia VN') }}</h3>
				<div class="content-about-us">
					<ul>
						{{ LANG.t('home_about', '<li>Nghiên cứu, trồng, chiết xuất các loại Sâm</li>
						<li>Cung cấp các loại trà, thảo dược, dược</li>
						<li>Cung cấp các sản phẩm về cây dược liệu</li>
						<li>Vườn ươm giống các loại cây thuốc quý.</li>') | raw }}

					</ul>
					<div class="image-about-home">
						<img src="{{ avatarAbout.getImageUrl }}" alt="">
					</div>
				</div>
			</div>
		</section>
	</div>
	<!-- product highlight -->
	<div class="product-highlights">
		<section class="container">
			<div class="title">
				<div class="content-title">
					<h3>{{ LANG.t('home_title_product_highlight',' sản phẩm nổi bật') }}</h3>
				</div>
				<p>{{ LANG.t('home_description_title_product_highlight',' Sâm hoàng gia Việt Nam') }}</p>
			</div>
			<div class="content-product-highlight">
				<div class="row">
				{% for special in specials %}
					<div class="col-md-3">
						<div class="item-product">
							<a href="{{ BASE_URL }}{{ special.getItemSlug }}">
								<div class="image">
									<img src="{{ listFilesSpecials[special.getId].getImageThumbUrl(239, 239, 2) }}" alt="">
								</div>
							</a>
							<div class="content-item-product">
								<h4>{{ special.getTitle }}</h4>
								<img src="{{ PUBLIC_ASSETS_URL }}img/border-product-home.png" alt="">
								<ul class="price-product">
									<li>{{ LANG.t('home_MSP',' MSP:') }} {{ special.getCode }}</li>
									<li>{{ LANG.t('home_price',' Giá:') }} <span>{{ special.getPrice | number_format }} {{ LANG.t('home_unit',' VND') }}</span></li>
								</ul>
								<div class="buynow">
									<a href="{{ BASE_URL }}cart/add/{{ special.getId }}" title="{% lang cart_buy_now_button_title = 'Mua ngay sản phẩm này' %}">
										{% lang cart_buy_now = 'Mua ngay' %}
									</a>
								</div>
							</div>
						</div>
					</div>
				{% endfor %}
				</div>
				<div class="show-all-product">
					<a href="{{ BASE_URL }}product" title="{% lang global_view_all = 'Xem tất cả' %}">
						{% lang global_view_all = 'Xem tất cả' %}
					</a>
				</div>
			</div>
		</section>
	</div><!-- end product highlight -->

	<!-- factory -->
	<div class="factory">
		<section class="container">
			<div class="title-home">
				<h2>{{ LANG.t('home_factory',' Vườn ươm - vùng nguyên dược liệu - nhà máy') }}</h2>
				<img src="{{ PUBLIC_ASSETS_URL }}img/border-title.png" alt="">
				<p>{{ LANG.t('home_description_title_product_highlight',' Sâm hoàng gia Việt Nam') }}</p>
			</div>
			<div class="row">
				{% for cate in cateFactory %}
					<div class="col-md-3">
						<div class="item-factory">
							<div class="image-factory">
								<a href="{{ BASE_URL }}{{ cate.getItemSlug }}">
									<img src="{{ listFilesFactory[cate.getId].getImageThumbUrl(263, 238, 2) }}" alt="">
								</a>
							</div>
							<h4><a href="{{ BASE_URL }}{{ cate.getItemSlug }}">{{ cate.getTitle }}</a></h4>
						</div>
					</div>
				{% endfor %}

				<div class="col-md-3">
					<div class="item-factory">
						<div class="image-factory">
							<a href="{{ BASE_URL }}product" title="{% lang product_title = 'Sản phẩm' %}">
								<img src="{{ PUBLIC_ASSETS_URL }}img/sam-ngoc-linh.jpg" alt="{% lang product_title = 'Sản phẩm' %}">
							</a>
						</div>
						<h4>
							<a href="{{ BASE_URL }}product" title="{% lang product_title = 'Sản phẩm' %}">
								{% lang product_title = 'Sản phẩm' %}
							</a>
						</h4>
					</div>
				</div>
			</div>
		</section>
	</div>
	<!-- end factory -->

	<!-- Outlets -->
	<div class="outlets">
		<section class="container">
			<div class="title-home">
				<h2>{{ LANG.t('home_outlets',' Hệ thống cửa hàng - đại lý') }}</h2>
				<img src="{{ PUBLIC_ASSETS_URL }}img/border-title.png" alt="">
				<p>{{ LANG.t('home_description_title_outlets',' Trung tâm Sâm Hoàng Gia Việt Nam') }}</p>
			</div>
		</section>
		<div class="content-outlets">
			<img src="{{ avatarOutlets.getImageUrl }}" alt="">
			<section class="container">
				<div class="checkin-outlets">
					<img src="{{ avatarOutletsCheck.getImageUrl }}" alt="">
				</div>
			</section>
		</div>

	</div>
	<!-- end -->

	<!-- content-home-bottom -->

	<div class="content-home-bottom">
		<section class="container">
			<div class="row">
				<div class="col-md-4">
					<div class="content-left">
						<div class="title-content-home">
							<h3>{{ LANG.t('home_news-left',' chuyên đề Sâm Việt Nam') }}</h3>
							<img src="{{ PUBLIC_ASSETS_URL }}img/border-title.png" alt="">
							<p>{{ LANG.t('home_description_title_product_highlight',' Sâm hoàng gia Việt Nam') }}</p>
						</div>
						<div class="list-content-left">
						{% for childcatnews in newsCate %}
							<div class="item-content-left">
								<div class="image">
									<a href="{{ BASE_URL }}{{ childcatnews.getItemSlug }}">
										<img src="{{ listFilesArticle[childcatnews.getId].getImageThumbUrl(108, 98, 2) }}" alt="">
									</a>
								</div>
								<div class="content">
									<a href="{{ BASE_URL }}{{ childcatnews.getItemSlug }}">
										<h4>{{ childcatnews.getTitle }}</h4>
										<img src="{{ PUBLIC_ASSETS_URL }}img/border-content.png" alt="">
										<h6>Ngày {{ childcatnews.getDate | date("m/d/Y")}}</h6>
										<p>{{ childcatnews.getIntro [:98] }}</p>
									</a>
								</div>
							</div>
						{% endfor %}
						</div>
					</div>
				</div>

				<div class="col-md-4">
					<div class="content-left">
						<div class="title-content-home">
							<h3>{{ LANG.t('home_news',' tin tức & sự kiện') }}</h3>
							<img src="{{ PUBLIC_ASSETS_URL }}img/border-title.png" alt="">
							<p>{{ LANG.t('home_description_title_product_highlight',' Sâm hoàng gia Việt Nam') }}</p>
						</div>
						<div class="list-content-left">
							{% for catnews in recentArticles %}
								<div class="item-content-left">
									<div class="image">
										<a href="{{ BASE_URL }}{{ catnews.getItemSlug }}">
											<img src="{{ listFilesArticlenews[catnews.getId].getImageThumbUrl(108, 98, 2) }}" alt="">
										</a>
									</div>
									<div class="content">
										<a href="{{ BASE_URL }}{{ catnews.getItemSlug }}">
											<h4>{{ catnews.getTitle }}</h4>
											<img src="{{ PUBLIC_ASSETS_URL }}img/border-content.png" alt="">
											<h6>Ngày {{ catnews.getDate | date("m/d/Y")}}</h6>
											<p>{{ catnews.getIntro [:98] }}</p>
										</a>
									</div>
								</div>
							{% endfor %}
						</div>
					</div>
				</div>

				<div class="col-md-4">
					<div class="content-left">
						<div class="title-content-home">
							<h3>{{ LANG.t('home_news-video',' Video giới thiệu sản phẩm') }}</h3>
							<img src="{{ PUBLIC_ASSETS_URL }}img/border-title.png" alt="">
							<p>{{ LANG.t('home_description_title_product_highlight',' Sâm hoàng gia Việt Nam') }}</p>
						</div>
						<div class="list-content-left">
							<div class="item-video">
								<iframe width="420" height="315" src="https://www.youtube.com/embed/{% lang home_video_youtube = 'iqBdUOxxNX4' %}" frameborder="0" allowfullscreen></iframe>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
	</div>


{% endblock body %}

{% block custom_js %}
<script type="text/javascript">
jQuery(document).ready(function($){
	$(".owl-carousel").owlCarousel({
		items: 10,
		autoPlay: 4000,
		autoplayTimeout:200,
		slideSpeed : 200,
		itemsCustom : [
			[0, 3],
			[450, 5],
			[600, 6],
			[700, 6],
			[1000, 9],
			[1100, 9],
		],
	});

	$(".owl-carousel-cate").owlCarousel({
		items: 4,
		navigation: false,
		pagination : false,
		autoPlay: 4000,
		itemsCustom : [
			[0, 1],
			[450, 1],
			[600, 2],
			[700, 3],
			[1000, 3],
			[1100, 4],
		],
	});
	var swiper = new Swiper('.swiper-container', {
        pagination: '.swiper-pagination',
        paginationClickable: '.swiper-pagination',
        nextButton: '.swiper-button-next',
        prevButton: '.swiper-button-prev',
        spaceBetween: 30,
        effect: 'fade',
        autoplay: {% setting home_slideshow_autoplay_speed = 4 %} * 1000,
        autoplayDisableOnInteraction: true,
        loop: true
    });

});
</script>
{% endblock custom_js %}