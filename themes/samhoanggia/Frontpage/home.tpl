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
                <!-- Add Pagination -->
                <div class="swiper-pagination swiper-pagination-white"></div>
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
						{{ LANG.t('home_about',' <li>Nghiên cứu, trồng, chiết xuất các loại Sâm</li>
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
								<img src="img/border-product-home.png" alt="">
								<ul class="price-product">
									<li>MSP: AD980</li>
									<li>Giá: <span>3 500 000 VND</span></li>
								</ul>
								<div class="buynow">
									<a href="">Mua ngay</a>
								</div>
							</div>
						</div>
					</div>
				{% endfor %}
				</div>
				<div class="show-all-product">
					<a href="">Xem tất cả</a>
				</div>
			</div>
		</section>
	</div><!-- end product highlight -->

	<!-- factory -->
	<div class="factory">
		<section class="container">
			<div class="title-home">
				<h2>Vườn ươm - vùng nguyên dược liệu - nhà máy</h2>
				<img src="img/border-title.png" alt="">
				<p>Sâm hoàng gia Việt Nam</p>
			</div>
			<div class="row">
				<div class="col-md-3">
					<div class="item-factory">
						<div class="image-factory">
							<a href="?p=system">
								<img src="img/img-factory.png" alt="">
							</a>
						</div>
						<h4><a href="">Vườn ươm</a></h4>
					</div>
				</div>
				<div class="col-md-3">
					<div class="item-factory">
						<div class="image-factory">
							<a href="?p=system">
								<img src="img/img-factory1.png" alt="">
							</a>
						</div>
						<h4><a href="">Vùng nguyên dược liệu</a></h4>
					</div>
				</div>
				<div class="col-md-3">
					<div class="item-factory">
						<div class="image-factory">
							<a href="?p=system">
								<img src="img/img-factory2.png" alt="">
							</a>
						</div>
						<h4><a href="">NHÀ MÁY</a></h4>
					</div>
				</div>
				<div class="col-md-3">
					<div class="item-factory">
						<div class="image-factory">
							<a href="?p=system">
								<img src="img/img-factory.png" alt="">
							</a>
						</div>
						<h4><a href=""> SẢN PHẨM</a></h4>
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
				<h2>Hệ thống cửa hàng - đại lý</h2>
				<img src="img/border-title.png" alt="">
				<p>Trung tâm Sâm Hoàng Gia Việt Nam</p>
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
							<h3>chuyên đề Sâm Việt Nam</h3>
							<img src="img/border-title.png" alt="">
							<p>Sâm hoàng gia Việt Nam</p>
						</div>
						<div class="list-content-left">
							<div class="item-content-left">
								<div class="image">
									<a href=""><img src="img/news-hom.png" alt=""></a>
								</div>
								<div class="content">
									<a href="">
										<h4>Thức ăn kỵ thuốc trong đông y</h4>
										<img src="img/border-content.png" alt="">
										<h6>Ngày 25/05/2016</h6>
										<p>Trong kho tàng kinh nghiệm dùng thuốc của Y học cổ truyền phương Đông, có một mảng tri thức quan...</p>
									</a>
								</div>
							</div>

							<div class="item-content-left">
								<div class="image">
									<a href=""><img src="img/news-home1.png" alt=""></a>
								</div>
								<div class="content">
									<a href="">
										<h4>Dị thảo kỳ quái mọc xuyên đá thải...</h4>
										<img src="img/border-content.png" alt="">
										<h6>Ngày 25/05/2016</h6>
										<p>Ông Trần Ngọc Lâm (Sapa, Lào Cai) vốn bị ung thư phổi, bị Bệnh viện 103 trả về từ 20 năm trước...</p>
									</a>
								</div>
							</div>

							<div class="item-content-left">
								<div class="image">
									<a href=""><img src="img/news-hom.png" alt=""></a>
								</div>
								<div class="content">
									<a href="">
										<h4>Trà thảo mộc tốt cho sức khỏe trong...</h4>
										<img src="img/border-content.png" alt="">
										<h6>Ngày 25/05/2016</h6>
										<p>Ông Trần Ngọc Lâm (Sapa, Lào Cai) vốn bị ung thư phổi, bị Bệnh viện 103 trả về từ 20 năm trước...</p>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="col-md-4">
					<div class="content-left">
						<div class="title-content-home">
							<h3>tin tức & sự kiện</h3>
							<img src="img/border-title.png" alt="">
							<p>Sâm hoàng gia Việt Nam</p>
						</div>
						<div class="list-content-left">
							<div class="item-content-left">
								<div class="image">
									<a href=""><img src="img/news-hom.png" alt=""></a>
								</div>
								<div class="content">
									<a href="">
										<h4>Nguy cơ Sâm Ngọc Linh Tuyệt chủng</h4>
										<img src="img/border-content.png" alt="">
										<h6>Ngày 25/05/2016</h6>
										<p>Sâm Ngọc Linh giả được bán công khai ở Kon Tum với đủ loại giá, từ vài ba triệu đến vài chục triệu đồng/kg củ tươi.</p>
									</a>
								</div>
							</div>

							<div class="item-content-left">
								<div class="image">
									<a href=""><img src="img/news-home1.png" alt=""></a>
								</div>
								<div class="content">
									<a href="">
										<h4>Thức ăn kị thuốc</h4>
										<img src="img/border-content.png" alt="">
										<h6>Ngày 25/05/2016</h6>
										<p>Ở độ tuổi từ 12 đến 15, cứ 20 gốc sâm cho 1 kg thì cả vườn sâm của ông cho khoảng 6,5 tấn. Với mỗi ....</p>
									</a>
								</div>
							</div>

							<div class="item-content-left">
								<div class="image">
									<a href=""><img src="img/news-hom.png" alt=""></a>
								</div>
								<div class="content">
									<a href="">
										<h4>Loài nấm đát như...</h4>
										<img src="img/border-content.png" alt="">
										<h6>Ngày 25/05/2016</h6>
										<p>Sâm là vị thuốc đứng đầu trong “tứ đại thuốc quý”của Y học cổ truyền là Sâm-Nhung-Quế-Phụ...</p>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="col-md-4">
					<div class="content-left">
						<div class="title-content-home">
							<h3>Video giới thiệu sản phẩm</h3>
							<img src="img/border-title.png" alt="">
							<p>Sâm hoàng gia Việt Nam</p>
						</div>
						<div class="list-content-left">
							<div class="item-video">
								<iframe width="420" height="315" src="https://www.youtube.com/embed/V-1cUnREU44" frameborder="0" allowfullscreen></iframe>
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
        autoplay: 4000,
        autoplayDisableOnInteraction: true,
        loop: true
    });

});
</script>
{% endblock custom_js %}