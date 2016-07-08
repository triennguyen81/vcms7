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
                <h3>{{ category.getTitle }}</h3>
                <img src="{{ PUBLIC_ASSETS_URL }}img/border-bot-title.png" alt="">
            </div>

            <div class="content-library">
                <div class="list-cat-poolspa">
	                {% for article in articles %}
	                    <div class="item-list-cat-poolspa">
	                        <div class="pull-left">
	                            {% for file in arrList %}
                                    {% if file.getData('item_id')==article.getId and file.getData('files_extension')=='pdf' %}
                                    <a href="{{ file.getImageUrl }}">
                                {% endif %}
                                {% endfor %}
	                                <img src="{{ listFilesArticle[article.getId].getImageThumbUrl(149, 91, 2) }}" alt="">
	                            </a>
	                            <div class="content-item">
	                                <h5>{{ article.getTitle }}</h5>
	                            </div>
	                        </div>
	                        <div class="pull-right">
                            {% for file in arrList %}
                                {% if file.getData('item_id')==article.getId and file.getData('files_extension')=='pdf' %}
                                <a target="_blank" href="{{ file.getImageUrl }}">Tải xuống</a>
                            {% endif %}
                            {% endfor %}
	                            
	                        </div>
	                    </div>
	                 {% endfor %}
                </div>
            </div>
            
        </div>
    </section>
</div>
{% include 'partials/partner.tpl' %}
{% endblock %}
{% block custom_js %}
{% endblock custom_js %}
