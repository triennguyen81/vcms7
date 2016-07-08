{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<section id="main-page">
    <div id="main" role="main">
        <div class="banner-slider img-banner">
            <img src="{{ PUBLIC_ASSETS_URL }}img/bk-about.jpg" alt="">
        </div>
        <!--end banner slider-->
        <!--breadrumd-->
        <section class="container">
            {% include 'partials/breadcrumb.tpl' %}

            <div class="content-about">
                <div class="title">
                    <h3>{{ data.getTitle }}</h3>
                    <img src="{{ PUBLIC_ASSETS_URL }}img/border-bot-title.png" alt="">
                </div>

                <div class="content-about">
                    <div class="list-img-project">
                        <div class="swiper-container">
                            <div class="swiper-wrapper">
                            {%  for img in listArticleFiles %}
                                <div class="swiper-slide">
                                    <img src="{{ img.getImageThumbUrl(1140,565,2) }}" alt="">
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
                   
                    {{ data.getContent | raw }}
                </div>
            </div>
            <div class="project-concern" id="relate-product">
                <div class="title-concern">
                    <h3>{{ LANG.t('project_relate_title','Dự án liên quan') }}</h3>
                </div>
                <div class="list-project-concern">
                    <div class="row">
                        <div class="owl-carousel owl-theme" id="owl-list-project-concern">
                            {% for relatedArticles in relatedArticles %}
                                <div class="item">
                                    <div class="img-project-conncern">
                                        <a href="{{ relatedArticles.getItemSlug }}">
                                            <img src="{{ listFiles[relatedArticles.getId].getImageThumbUrl(264, 172, 2) }}" alt="">
                                        </a> 
                                    </div>
                                    <div class="content-project-concern">
                                        <a href="{{ relatedArticles.getItemSlug }}">
                                            <h5>{{ relatedArticles.getTitle }}</h5>
                                            <p>{{ relatedArticles.getIntro [0:100]}}...</p>
                                        </a>
                                    </div>
                                </div>
                            {% endfor %}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</section>
{% include 'partials/partner.tpl' %}
{% endblock %}
{% block custom_js %}
{% endblock custom_js %}
