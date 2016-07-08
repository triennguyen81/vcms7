{% extends 'layout.tpl' %}

{% block custom_css %}

{% endblock custom_css %}

{% block body %}

<div id="main" role="main">
    <div class="banner-slider">
        <div class="swiper-container">
            {% include 'partials/banner.tpl' %}
        </div>
    </div>
    <!--end banner slider-->

    <!--breadrumd-->
    <section class="container">
        {% include 'partials/breadcrumb.tpl' %}

        <div class="content-about">
            <div class="title">
                <h3>{{ LANG.t('project_title','Dự án') }}</h3>
                <img src="{{ PUBLIC_ASSETS_URL }}img/border-bot-title.png" alt="">
            </div>

            <div class="main-content">
                <div class="list-project">
                    <div class="row">
                        {% for article in articles %}
                            <div class="col-md-4 item-project">
                                <div class="img-project-conncern">
                                    <a href="{{ article.getItemSlug }}">
                                        <img src="{{ listFiles[article.getId].getImageThumbUrl(360, 235, 2) }}" alt="">
                                    </a> 
                                </div>
                                <div class="content-project-concern">
                                    <a href="{{ article.getItemSlug }}">
                                        <h5>{{ article.getTitle }}</h5>
                                        <p>{{ article.getIntro [0:100]}}...</p>
                                    </a>
                                </div>
                            </div>
                        {% endfor %}
                    </div>
                </div>
                {% include 'partials/paging.tpl' %}
            </div>
        </div>
    </section>

</div>
<style type="text/css">
    
    .content-about h5{
        margin-bottom: 0px
    }
</style>
{% include 'partials/partner.tpl' %}

{% endblock %}

{% block custom_js %}

{% endblock custom_js %}

