{% extends 'layout.tpl' %}
{% block body %}
<section id="main-home" class="detail-page">
    <section class="container">
        {% include 'partials/breadcrumb.tpl' %}

        <div class="main-news">
            <div class="row">
                <div class="col-md-3">
                    {% include 'News/sidebar-news.tpl' %}
                </div><!-- end sidebar-new -->

                <div class="col-md-9">
                    <div class="main-news-detail">
                        <h4>{{ data.getTitle }}</h4>

                        <div class="content-news-detail">
                            <div class="img-news-detai">
                                <img src="{{ listFiles[data.getId].getImageUrl }}" alt="">
                            </div>
                            <h5><img src="{{ PUBLIC_ASSETS_URL }}img/lock-news-detail.png" alt="">{{ data.getDate|date("d/m/Y") }}</h5>  
                            {{ data.getContent | raw }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="list-partner">
            {% include 'partials/partner.tpl' %}
        </div>
    </section>
</section><!-- #page-header -->
{% endblock %}
{% block rightsidebar %}
{# just for making global right sidebar blank in this view #}
{% endblock %}
