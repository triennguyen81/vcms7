{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<section id="wrap-breadcrumb">
<div class="container">
    <div class="row">
        <div class="col-md-3">
            Menu
        </div>

        <div class="col-md-9">
            Breadcrumb
        </div>
    </div><!-- .row -->
</div><!-- .container -->
</section><!-- #wrap-breadcrumb -->

<div id="news-page" class="page">
<div class="container">
    <header class="page-head spec-head">
        <h2 class="title">{{ data.getTitle }}</h2>
    </header><!-- .page-head -->
    <main>
        <div class="row">
            {% for key, row in list %}
                <div class="col-md-3 col-sm-6 wrap-news-item">
                    <div class="news-item">
                        <a class="img" href="{{ row.getLink }}" title="{{ row.getTitle }}">
                            <img class="img-responsive img-full" src="{{ PUBLIC_ASSETS_URL }}img/news/01.jpg"/>
                            <h2 class="title">{{ row.getTitle }}</h2>
                        </a>
                        <div class="date"><i class="fa fa-calendar-check-o"></i> {{ row.getDate }}</div>
                        <div class="desc">
                            <span>{{ row.getIntro }}</span>
                            <a class="more" href="{{ row.getLink }}">Xem thêm</a>
                        </div>
                    </div><!-- .news-item -->
                </div><!-- .wrap-news-item -->

                <div class="clearfix visible-sm" bd-if="!($k%2)"></div>
            {% endfor %}
        </div><!-- .row -->
    </main>
</div><!-- .container -->
</div><!-- #news-page -->
{% endblock %}
{% block custom_js %}
{% endblock custom_js %}
