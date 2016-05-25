{% extends 'layout.tpl' %}
{% block body %}
<section id="page-header" class="page-news">
    <section class="container">
        {% include 'partials/breadcrumb.tpl' %}
        <div class="main-news">
            <div class="row">
                <div class="col-md-3">
                    {% include 'News/sidebar-news.tpl' %}
                </div><!-- end sidebar-new -->

                <div class="col-md-9">
                    <div class="list-news-page">
                        <div class="row">
                            {% for news in articles %}
                            <div class="col-md-6">
                                <div class="item-news">
                                    <div class="img-news">
                                        <a href="{{ news.getItemSlug }}">
                                            <img style="width:245px;height:203px" src="{{ listFiles[news.getId].getImageUrl }}" alt="">
                                        </a>
                                    </div>
                                    <div class="content-news">
                                        <a href="{{ news.getItemSlug }}">
                                            <div class="title-content">
                                                <h3>{{ news.getTitle }}</h3>
                                                <p><img src="{{ PUBLIC_ASSETS_URL }}img/lock.png" alt="">{{ news.getDate | date("d/m/Y") }}</p>
                                            </div>
                                            <p>Duis aute irure dolor reprehenderit in tiing voluptate velit esse</p>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            {% endfor %}
                        </div>
                    </div> <!-- end list-news -->
                {% include 'partials/paging.tpl' %}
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
