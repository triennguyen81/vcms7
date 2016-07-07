{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<section id="main-page">
    {% include 'partials/banner_page.tpl' %}
    <section class="container">
        <div class="row">
            <div class="col-md-3">
                {% include 'partials/sidebar.tpl' %}
            </div>
            <div class="col-md-9">
                <div class="news-cate">
                    <div class="title title-page">
                    {% set nameFirst = titArticle | first  %}
                        <h4>{{ nameFirst.getTitle }}</h4>
                    </div>
                    <div class="content-detail">
                        <h5>{{ data.getTitle }}</h5>
                        {{ data.getContent | raw }}
                        <div class="comment">
                            <div class="fb-like" data-href="https://developers.facebook.com/docs/plugins/" data-layout="button" data-action="like" data-show-faces="true" data-share="true"></div>
                            <div class="fb-comments" data-href="http://localhost:8888/thucphamsach/" data-numposts="5"></div>
                        </div>
                    </div>
                </div>
                <div class="product product-concern product-concern-news">
                    <div class="title">
                        <h3>{{ LANG.t('service_news_concern',' DỊCH VỤ LIÊN QUAN') }}</h3>
                    </div>
                    <div class="list-product">
                        <div class="row">
                            <div class="owl-carousel owl-theme owl-list-product-news">
                                {% for relatedService in relatedArticles %}
                                    <div class="col-md-6">
                                        <div class="detail-news">
                                            <a href="{{ relatedService.getItemSlug }}" class="image"><img src="{{ listFiles[relatedService.getId].getImageThumbUrl(418, 245, 2) }}"></a>
                                            <div class="content-news-pro">
                                                <a href="{{ relatedService.getItemSlug }}"><h4>{{ relatedService.getTitle }}</h4></a>
                                                <p>{{ relatedService.getIntro [0:100]}}...</p>
                                                <a class="view-more" href="{{ relatedService.getItemSlug }}"><i class="fa fa-caret-right" aria-hidden="true"></i> Xem thêm</a>
                                            </div>
                                        </div>
                                    </div>
                                {% endfor %}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {% include 'partials/product_highlight.tpl' %}
    </section>

</section>
{% endblock %}
{% block custom_js %}
    <div id="fb-root"></div>
    <script>(function(d, s, id) {
      var js, fjs = d.getElementsByTagName(s)[0];
      if (d.getElementById(id)) return;
      js = d.createElement(s); js.id = id;
      js.src = "//connect.facebook.net/vi_VN/sdk.js#xfbml=1&version=v2.6";
      fjs.parentNode.insertBefore(js, fjs);
    }(document, 'script', 'facebook-jssdk'));</script>
{% endblock custom_js %}