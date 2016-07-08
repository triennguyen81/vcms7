{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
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

            <div class="content-library">
                <div class="list-cat-poolspa">
                {%for dc in listDoc%}
                    <div class="item-list-cat-poolspa">
                        <div class="pull-left">
                            <a href="">
                                <img src="img/img-cat-poolspa.jpg" alt="">
                            </a>
                            <div class="content-item">
                                <h5>{{dc.getId}}</h5>
                            </div>
                        </div>
                        <div class="pull-right">
                            <a href="">Tải xuống</a>
                        </div>
                    </div>
                {%endfor%}
                </div>
            </div>
            
        </div>
    </section>
</div>
{% endblock %}
{% block custom_js %}
{% endblock custom_js %}
