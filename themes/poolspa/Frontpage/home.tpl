{% extends 'layout.tpl' %}

{% block custom_css %}

{% endblock custom_css %}

{% block breadcrumb %}
{% endblock %}

{% block body %}
<div id="main" role="main">
    <div class="banner-slider" id="slider">
        <div class="swiper-container">
            <div class="swiper-wrapper">
            {% for banner in banners %}
                <div class="swiper-slide">    
                {% if banner.getData('description') != '' %}                
                        <div class="intro-banner">
                            <h3 class='title'>{{banner.getData('title')}}</h3>
                            <p class='desc'>{{banner.getData('description')}}</p>
                            <a class='more' href="{{banner.getData('url')}}">{{ LANG.t('home_more_banner',' Xem thêm') }}</a>
                        </div>
                {% endif %}
                    <img src="{{ banner.getImageUrl }}">
                </div>
            {% endfor %}
            </div>
            <!-- Add Pagination -->
            <!-- Add Arrows -->
            <div class="swiper-button-next swiper-button-white"></div>
            <div class="swiper-button-prev swiper-button-white"></div>
        </div>
        <img class="bottom-bn" src="{{ PUBLIC_ASSETS_URL }}/img/vien.png">
    </div>
    <!--end banner slider-->

            
    <section class="container">
        <div class="solution-spa">
            <div class="title-solution-spa">
                <h3>{{ LANG.t('home_title_solution',' GIẢI PHÁP TOÀN DIỆN HỒ BƠI & Spa') }}</h3>
                <img src="{{ PUBLIC_ASSETS_URL }}img/border-bot-title.png" alt="">
                <p>{{ LANG.t('home_desc_solution',' Hỗ trợ trực tiếp về chuyên môn, công nghệ chuyển giao, giải pháp kinh doanh & tiếp thị chuyên nghiệp') }}</p>
            </div>
            <div class="list-solution-spa">
                <ul>
                {% set i = 0 %}
                {% for solution in solution %}
                    {% set i = i+1 %}
                        {% if i == 1 %}
                        <li data-wow-duration="1s" class="section--green wow slideInLeft">
                            <a href="{{ solution.getItemSlug }}">
                                <img src="{{ listFilesArticleSolution[solution.getId].getImageThumbUrl(86, 86, 2) }}" alt="">
                                <p>{{ solution.getTitle }}</p>
                            </a>
                        </li>
                        {% endif %}

                        {% if i == 2 %}
                            <li data-wow-duration="2s" class="section--green wow slideInLeft">
                                <a href="{{ solution.getItemSlug }}">
                                    <img src="{{ listFilesArticleSolution[solution.getId].getImageThumbUrl(86, 86, 2) }}" alt="">
                                    <p>{{ solution.getTitle }}</p>
                                </a>                            
                            </li>
                        {% endif %}

                        {% if i == 3 %}
                            <li data-wow-duration="3s" class="section--green wow slideInLeft">
                                <a href="{{ solution.getItemSlug }}">
                                    <img src="{{ listFilesArticleSolution[solution.getId].getImageThumbUrl(86, 86, 2) }}" alt="">
                                    <p>{{ solution.getTitle }}</p>
                                </a>
                            </li>
                        {% endif %}

                        {% if i == 4 %}
                            <li class="section--purple wow slideInRight" data-wow-delay="1.5s">
                                <a href="{{ solution.getItemSlug }}">
                                    <img src="{{ listFilesArticleSolution[solution.getId].getImageThumbUrl(86, 86, 2) }}" alt="">
                                    <p>{{ solution.getTitle }}</p>
                                </a>
                            </li>
                        {% endif %}

                        {% if i == 5 %}
                            <li class="section--purple wow slideInRight" data-wow-delay="2s">
                                <a href="{{ solution.getItemSlug }}">
                                    <img src="{{ listFilesArticleSolution[solution.getId].getImageThumbUrl(86, 86, 2) }}" alt="">
                                    <p>{{ solution.getTitle }}</p>
                                </a>
                            </li>
                        {% endif %}

                        {% if i == 6 %}
                            <li class="section--purple wow slideInRight" data-wow-delay="2.5s">
                                <a href="{{ solution.getItemSlug }}">
                                    <img src="{{ listFilesArticleSolution[solution.getId].getImageThumbUrl(86, 86, 2) }}" alt="">
                                    <p>{{ solution.getTitle }}</p>
                                </a>
                            </li>
                        {% endif %}
                {% endfor %}                 
                </ul>
            </div>
        </div>
    </section>

    <!--solution swim spa-->

    <div class="product-home">
        <section class="container">
            <div class="title title-product-home">
                <h3>{{ LANG.t('home_title_pro',' SẢN PHẨM & DỊCH VỤ NỔI BẬT') }}</h3>
                <img src="{{ PUBLIC_ASSETS_URL }}img/border-bot-title.png" alt="">
                <p>{{ LANG.t('home_desc_pro',' Chúng tôi khẳng định và cam kết đem đến sản phẩm, dịch vụ tốt nhất cho quý khách hàng & đối tác') }}</p>
            </div>
        </section>
        <div class="list-product-home">
            <section class="container">
                <div class="owl-carousel owl-theme" id="owl-list-product-home">
                    {% for cate in cateProduct %}
                        {% if cate.getLevel == 0 %}
                            <div class="item">
                                <a href="{{ BASE_URL }}{{ cate.getPath }}">
                                    <img src="{{ listFilesCateProduct[cate.getId].getImageThumbUrl(265, 204, 2) }}" alt="">
                                    <div class="content-item-product-home">
                                        <h4>{{ cate.getTitle }}</h4>
                                        <p>{{ cate.getIntro [0:100] | striptags | raw}}...</p>
                                    </div>
                                </a>
                            </div>
                        {% endif %}
                    {% endfor %}
                </div>

                <div class="see-more">
                    <a href="{{ BASE_URL }}product">{{ LANG.t('home_view_all_product',' Xem tất cả ') }}<i class="fa fa-angle-right"></i></a>
                </div>
                <!--end list product-->

                <div class="list-partner">
                    <ul id="scroller">
                    {% for partner in partners %}
                        <li>
                            <a target="_blank" href="{{partner.getData('url')}}"><img src="{{ partner.getImageUrl }}" alt=""></a>
                        </li>
                    {% endfor %}
                    </ul>
                </div>
            </section>
        </div>
    </div>

</div>


{% endblock body %}

{% block custom_js %}
<script type="text/javascript">
jQuery(document).ready(function($){
	 wow = new WOW(
      {
        animateClass: 'animated',
        offset:       100,
        callback:     function(box) {
          console.log("WOW: animating <" + box.tagName.toLowerCase() + ">")
        }
      }
    );
    wow.init();
    document.getElementById('moar').onclick = function() {
      var section = document.createElement('section');
      section.className = 'section--purple wow fadeInDown';
      this.parentNode.insertBefore(section, this);
    };

});
</script>
{% endblock custom_js %}