{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<section id="news-page">
    <section class="container">
        <div class="row">
            <div class="col-md-3">
                <section class="detail-page sidebar-top">
                    {% include 'Product/category_menu.tpl' %}
                </section>
            </div>
            <div class="col-md-9">
                {% include 'partials/breadcrumb.tpl' %}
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

        <div class="news-top">
            {{ MENU.render('menu-news') }}
        </div>
        <div class="content-news">
            <div class="row">
                <div class="col-md-12">
                    <div class="news-detail">
                        {{data.getContent | raw }}
                    </div>
                </div>
            </div>
        </div>
    </section>
</section>
{% endblock %}
{% block custom_js %}
{% endblock custom_js %}
