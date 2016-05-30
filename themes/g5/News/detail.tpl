{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<section id="main-page">
    <div class="news-page">
        <section class="container">
            <div class="product-detail-top">
                <div class="row">
                    <div class="col-md-3">
                        {% include 'partials/sidebar-products-detail.tpl' %}
                    </div>
                    <div class="col-md-9">
                        <div id="breadcrumb">
                            <ul class="list breadcrumb">
                                <li><a href="?p=home">TRANG CHỦ </a></li>
                                <li><a href="?p=products">THIẾT BỊ TIN HỌC </a></li>
                                <li> ỔNG CỨNG NGOÀI</li>
                            </ul>
                            <div class="clearfix"></div>
                        </div><!-- #breadcrumb -->
                        <div class="like">
                            <p>Like và chia sẻ: </p>
                            <div class="social">
                                <!-- Go to www.addthis.com/dashboard to customize your tools -->
                                <script type="text/javascript" src="//s7.addthis.com/js/300/addthis_widget.js#pubid=ra-56fcd4647fbd1d24"></script>
                                <!-- Go to www.addthis.com/dashboard to customize your tools -->
                                <div class="addthis_native_toolbox"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="news-top">
                {{ MENU.render('menu-news') }}
            </div>
            <div class="content-news">
                <div class="row">
                    <div class="col-md-9">
                        <div class="news-detail">
                            {{data.getContent | raw}}
                        </div>
                        <section id="relate-product" class="product-concern news-detail-concern">
                            <div class="relate-title title">
                                <h4>{% lang news_relate = "Tin iên quan" %}</h4>
                            </div>
                            <div class="row">
                                <div class="owl-carousel owl-theme list-product" id="owl-list-news-concern">
                                    {% for article in relatedArticles %}
                                        <div class="item">
                                            <a href="{{ article.getItemSlug }}">
                                                <img src="{{ listFiles[article.getId].getImageThumbUrl(263, 156) }}" alt="">
                                                <p>{{ article.getTitle }}</p>
                                            </a>
                                        </div>
                                    {% endfor %}
                                </div>
                                <div class="get-comment-fb">
                                    <div id="fb-root"></div>
                                    <div id="fb-root"></div>
                                    <script>(function(d, s, id) {
                                      var js, fjs = d.getElementsByTagName(s)[0];
                                      if (d.getElementById(id)) return;
                                      js = d.createElement(s); js.id = id;
                                      js.src = "//connect.facebook.net/vi_VN/sdk.js#xfbml=1&version=v2.5";
                                      fjs.parentNode.insertBefore(js, fjs);
                                    }(document, 'script', 'facebook-jssdk'));</script>

                                    <div class="fb-comments" data-href="http://demo.websiteviet.com/kinhmat/" data-numposts="1"></div>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div class="col-md-3">
                        <?php require_once('sidebar-news.php') ?>
                    </div>
                </div>
            </div>
        </section>
    </div>
</section>
{% endblock %}
{% block custom_js %}
{% endblock custom_js %}
