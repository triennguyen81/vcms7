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
                        <h3>{{ LANG.t('news_news_concern',' TIN LIÊN QUAN') }}</h3>
                    </div>
                    <div class="list-product">
                        <ul>
                            <div class="owl-carousel owl-theme owl-list-news-relate">
                                {% for itemNews in relatedArticles %}      
                                    <li><a href="">{{ itemNews.getTitle }}</a></li>
                                {% endfor %}
                                </li> 
                            </div>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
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
