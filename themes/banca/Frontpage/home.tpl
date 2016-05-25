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
<div class="main-content-home">
        <section class="container">
            <div class="img-download">
                <div class="row">
                    <div class="col-md-10 col-md-offset-1">
                        <ul>
                            <li><a href="{% lang link_chplay = '' %}"><img src="{{PUBLIC_ASSETS_URL}}/img/img-chplay.png" alt=""></a></li>
                            <li><a href="{% lang link_playnow = '' %}"><img src="{{PUBLIC_ASSETS_URL}}/img/img-playnow.png" alt=""></a></li>
                            <li><a href="{% lang link_facebook = '' %}"><img src="{{PUBLIC_ASSETS_URL}}/img/img-facebook.png" alt=""></a></li>
                            <li><a href="{% lang link_appstore = '' %}"><img src="{{PUBLIC_ASSETS_URL}}/img/img-appstore.png" alt=""></a></li>
                            <li><a href="{% lang link_apk = '' %}"><img src="{{PUBLIC_ASSETS_URL}}/img/img-apk.png" alt=""></a></li>
                            <li><a href="{% lang link_wp = '' %}"><img src="{{PUBLIC_ASSETS_URL}}/img/img-wp.png" alt=""></a></li>
                        </ul>
                    </div>
                </div>
            </div>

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
        </section>
		

        <div class="home-about">
            <section class="container">
                <div class="main-home-about">
                    <div class="row">
                        <div class="col-md-5">
                            <div class="content-home-about-left">
                                <img src="{{PUBLIC_ASSETS_URL}}/img/bk-home-about-left.png" alt="">
                                <div class="image">
                                    <img src="{{ homeavatar.getImageUrl }}" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="content-home-about-right">
                                <!-- <h2>GIỚI THIỆU VỀ <span>GAME</span></h2>
                                <h5>Game bắn cá đổi thưởng, bắn cá đổi xu, bắn cá đổi thẻ cào, bắn cá đổi tiền hàng đầu trên đa nền tảng.</h5>
                                <p><i class="fa fa-star" aria-hidden="true"></i> Có thể chơi trên <span class="color-red">Android, iOS, Windows</span></p>
                                <p><i class="fa fa-star" aria-hidden="true"></i> 4 người <span class="color-red">chơi online</span> / phòng</p>
                                <p><i class="fa fa-star" aria-hidden="true"></i> Bắn <span class="color-red">16 loại cá</span> sinh động, đặc biệt <span class="color-black">Rồng Vàng</span> giá trị lên đến $<span class="color-red">5 triệu đồng</span> $</p>
                                <p><i class="fa fa-star" aria-hidden="true"></i> Với <i class="fa fa-caret-right" aria-hidden="true"></i><span class="color-red">7 loại súng</span> <i class="fa fa-caret-right" aria-hidden="true"></i>khác nhau với mức cược từ ×1 tới ×100</p>
                                <p><i class="fa fa-star" aria-hidden="true"></i> Kiếm ngọc <span class="color-red">đổi thẻ cào</span> từ 20 – 500K Viettel, Mobifone, Vinaphone</p>
                                <p><i class="fa fa-star" aria-hidden="true"></i> Hoặc <i class="fa fa-refresh" aria-hidden="true"></i><span class="color-red">đổi tiền mặt </span><i class="fa fa-refresh" aria-hidden="true"></i> thông qua hệ thống đại lý trên toàn quốc (đang thực hiện)</p>
                                <p><i class="fa fa-star" aria-hidden="true"></i> <span class="color-red">Mời bạn bè</span> chơi game để nhận thưởng</p>
                                <p><i class="fa fa-star" aria-hidden="true"></i> Sự kiện <span class="color-red">quay số may mắn</span> nhận iPhone, Samsung (hàng tháng) và nhận Macbook (hàng quý)</p> -->
                                {{ about.getContent | raw }}
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <div class="home-news">
            <section class="container">
                <div class="title">
                    <h4>{% lang home_news = 'Tin tức' %}</h4>
                </div>
                <div class="list-item-news-home">
                    <div class="row">
                    <div class="owl-carousel owl-theme" id="owl-list-news-home">
                        {% for catnews in recentArticles %}
                            <div class="col-md-3">
                                <div class="item-news-home">
                                    <a href="{{ BASE_URL }}{{ catnews.getItemSlug }}">
                                        <div class="image">
                                            <img src="{{ listFilesArticlenews[catnews.getId].getImageThumbUrl(263, 263, 2) }}" alt="">
                                        </div>
                                        <div class="content-news">
                                            <h6>{{ catnews.getDate | date("m/d/Y")}}</h6>
                                            <h3>{{ catnews.getTitle }}</h3>
                                            <p>{{ catnews.getIntro [:98] }}</p>
                                        </div>
                                    </a>
                                    <div class="see-detail">
                                        <a href="{{ BASE_URL }}{{ catnews.getItemSlug }}">{% lang home_news_more = 'Chi tiết' %} <i class="fa fa-angle-right" aria-hidden="true"></i></a>
                                    </div>
                                </div>
                            </div>
                        {% endfor %}
                    </div>
                    </div>
                </div>
            </section>
        </div>
	</div>



{% endblock body %}

{% block custom_js %}
<script type="text/javascript">
jQuery(document).ready(function($){

});
</script>
{% endblock custom_js %}