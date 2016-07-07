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
                    </div>
			    {% endfor %} 
            </div>
            <!-- Add Arrows -->
            <div class="swiper-button-next swiper-button-white"></div>
            <div class="swiper-button-prev swiper-button-white"></div>
        </div>
	</div>
	<div class="slider-product">
		<section class="container">
			<div class="row">
				<div class="col-md-3">
					{% include 'partials/sidebar.tpl' %}
				</div>
				<div class="col-md-9">
					<div class="product product-sale">
						<div class="title">
							<h3>{% lang home_pro_title = 'SẢN PHẨM BÁN CHẠY' %}</h3>
						</div>
						<div class="list-product">
							<div class="row">
								<div class="owl-carousel owl-theme owl-list-product">
									{% for special in specials %}
										<div class="col-md-4 ">
											<div class="item-product">
												<a href="{{ special.getItemSlug }}">
													<div class="image">
														<img src="{{ listFilesSpecials[special.getId].getImageThumbUrl(248, 181, 2) }}">
													</div>
												</a>
												<a href="{{ special.getItemSlug }}">
													<div class="content">
														<h5>{{ special.getTitle }}</h5>
														<h4>{{ special.getPrice |number_format }} {{ LANG.t('home_unit',' ₫ / Kg') }}</h4>
													</div>
												</a>
											</div>
										</div>
									{% endfor %}
								</div>
							</div>
						</div>
					</div>
					<div class="product product-news">
						<div class="title">
							<h3>{% lang home_pro_new_title = 'SẢN PHẨM Mới' %}</h3>
							<p>{% lang home_pro_new_title_desc = 'Lựa chọn sản phẩm và chất lượng mang lại giá trị dinh dưỡng cao cho gia đình bạn' %}</p>
						</div>
						<div class="list-product">
							<div class="row">
								<div class="owl-carousel owl-theme owl-list-product">
								{% for productNews in productNews %}
									<div class="col-md-4 ">
										<div class="item-product">
											<a href="{{ productNews.getItemSlug }}">
												<div class="image">
													<img src="{{ listFilesProductNews[productNews.getId].getImageThumbUrl(248, 181, 2) }}">
												</div>
											</a>
											<a href="{{ productNews.getItemSlug }}">
												<div class="content">
													<h5>{{ productNews.getTitle }}</h5>
													<h4>{{ productNews.getPrice | number_format }} {{ LANG.t('home_unit',' ₫ / Kg') }}</h4>
												</div>
											</a>
										</div>
									</div>
								{% endfor %}
								</div>
							</div>
						</div>
					</div>
				</div>
				
			</div>
			
		</section>
	</div> <!-- list product sale - news -->
	<div class="main-home">
		<section class="container">
		{% set key =0 %}
			{% for listCate in cateProduct %}
			{% set key = key + 1 %}

					{% if key == 1 %}
				{% set banner= bannerHome | first %}
					<div class="banner-top">
						<img src="{{ banner.getImageUrl }}" alt="">
					</div>
					{% elseif key==3 %}
						{% for bn in bannerHome | slice(1, 1) %}
						<div class="banner-top">
							<img src="{{ bn.getImageUrl }}" alt="">
						</div>
						{% endfor %}
					{% endif %}	
				<div class="product-cate">
					<div class="row">
						<div class="col-md-6 product">
							<div class="title">
								<h3>{{ listCate.getTitle }}</h3>
								<p>{{ listCate.getIntro }}</p>
							</div>
							<div class="list-product">
								<div class="row">
									<div class="owl-carousel owl-theme owl-list-cate">
										{% for item in listFilesCatePro[listCate.getId] %}
											<div class="col-md-4 ">
												<div class="item-product">
													<a href="{{ item.getItemSlug }}">
														<div class="image">
															<img src="{{ listFile[item.getId].getImageThumbUrl(248, 181, 2) }}">
														</div>
													</a>
													<a href="{{ item.getItemSlug }}">
														<div class="content">
															<h5>{{ item.getTitle }}</h5>
															<h4>{{ item.getPrice | number_format }} {{ LANG.t('home_unit',' ₫ / Kg') }}</h4>
														</div>
													</a>
												</div>
											</div>
										{% endfor %}
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="img-banner-cate">
								<img src="{{ filesCateProduct[listCate.getId].getImageThumbUrl(571, 420, 2) }}" alt="">
							</div>
						</div>
					</div>
				</div>
			{% endfor %}

			<!-- <div class="banner-top banner-bottom">
				<img src="img/banner-top.png" alt="">
			</div> -->

			
			
		</section>
	</div>

	<div class="news-home">
		<section class="container">
			<div class="row">
				<div class="col-md-6">
					<div class="product list-video">
						<div class="title">
							<h3>{% lang home_video_title = 'VIDEO CLIP TIN TỨC' %}</h3>
							<p>{% lang home_video_title_desc = 'Lựa chọn sản phẩm và chất lượng mang lại giá trị dinh dưỡng cao cho gia đình bạn' %}</p>
							<a href="{{ BASE_URL }}video">Xem thêm tất cả <i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>
						</div>
						<div class="slider-video">
							<div id="gallery">
								{% for itemNewVideo in recentArticles %}
									<a href="{{ itemNewVideo.getVideo }}"></a>
								{% endfor %}
							</div><!-- #gallery -->
						</div>	
					</div>
				</div>
				<div class="col-md-6">
					<div class="product list-news">
						<div class="title">
							<h3>{% lang home_news_title = 'TIN TỨC' %}</h3>
							<p>{% lang home_news_title_desc = 'Lựa chọn sản phẩm và chất lượng mang lại giá trị dinh dưỡng cao cho gia đình bạn' %}</p>
							<a href="{{ BASE_URL }}news">Xem thêm tất cả <i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>
						</div>
						<div class="list-item-news">
							{% for itemNew in recentArticles %}
								<div class="item-news">
									<a href="{{ itemNew.getItemSlug }}">
										<div class="image">
											<img src="{{ listFilesArticlenews[itemNew.getId].getImageThumbUrl(133, 114, 2) }}">
										</div>	
									</a>
									<div class="content">
										<p class="date-time">{{ itemNew.getDate | date("m/d")}}<br>
												{{ itemNew.getDate | date("Y")}}
										</p>
										<a href="{{ itemNew.getItemSlug }}"><h5>{{ itemNew.getTitle }}</h5></a>
										<p>{{ itemNew.getIntro [0:100]}}... </p>
										<a href="{{ itemNew.getItemSlug }}" class="see-more">Xem thêm <i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>
									
									</div>
								</div>
							{% endfor %}
						</div>
					</div>
				</div>
			</div>
		</section>
	</div>

		
</section><!-- #page-header -->


{% endblock body %}

{% block custom_js %}
<script type="text/javascript">
jQuery(document).ready(function($){
	$('#gallery').fotorama({
	  	nav : 'thumbs',
	  	width: '100%',
	  	fit : 'cover',
	  	minheight: '170',
	  	maxheight: '500',
	    ratio: 16/9,
	    thumbwidth : 110,
	    thumbheight:100,
	    thumbmargin :10,
	    thumbborderwidth :2,
	    allowfullscreen: true,
	});
	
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