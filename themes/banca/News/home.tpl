{% extends 'layout.tpl' %}

{% block custom_css %}

{% endblock custom_css %}

{% block body %}

<section id="main-page">

	<div class="container">

		<div class="row">

			<div id="wraper-news" class="list-news">

			{% for article in articles %}

				<div class="col-md-3">
                    <div class="item-news-home">
                        <a href="{{ BASE_URL }}{{ article.getItemSlug }}">
                            <div class="image">
                                <img src="{{ listFiles[article.getId].getImageThumbUrl(263, 263, 2) }}" alt="">
                            </div>
                            <div class="content-news">
                                <h6>{{ article.getDate | date("m/d/Y")}}</h6>
                                <h3>{{ article.getTitle }}</h3>
                                <p>{{ article.getIntro [:98] }}</p>
                            </div>
                        </a>
                        <div class="see-detail">
                            <a href="{{ BASE_URL }}{{ article.getItemSlug }}">{% lang home_news_more = 'Chi tiết' %} <i class="fa fa-angle-right" aria-hidden="true"></i></a>
                        </div>
                    </div>
                </div>

			{% endfor %}

			</div>
			<div class="col-md-12">
			{% include "partials/paging.tpl" %}
			</div>
		</div>

	</div>

</section>

{% endblock %}

{% block custom_js %}

{% endblock custom_js %}

