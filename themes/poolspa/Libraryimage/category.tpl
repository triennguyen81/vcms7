{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<section id="main-home" class="detail-page">
	<div class="main-product">
		<div class="banner-slider">
            <div class="banner-slider img-banner">
                <img src="{{ PUBLIC_ASSETS_URL }}img/bk-about.jpg" alt="">
            </div>
        </div>
		<div class="main-content-product">
	        {% include 'partials/breadcrumb.tpl' %}
			<section class="container">
				<div class="title">
                    <h3>{{ category.getTitle }}</h3>
                    <img src="{{ PUBLIC_ASSETS_URL }}img/border-bot-title.png" alt="">
                </div>
				<div class="content-library">
					<div class="row">
						{% for article in articles %}
	                        <div class="col-md-3 item-image-activity">
                                <div class="img-active">
                                    <a href="{{ listFilesArticle[article.getId].getImageUrl }}" class="html5lightbox" data-group="setimg">
                                        <img src="{{ listFilesArticle[article.getId].getImageThumbUrl(263, 165, 2) }}" alt="">
                                    </a>
                                    {% for file in arrListLibrary %}
		                                {% if file.getData('item_id')==article.getId %}
		                                <a href="{{ file.getImageUrl }}" class="html5lightbox" data-group="setimg"></a>
		                            {% endif %}
		                            {% endfor %}
                                </div>
                                <a href="{{ listFilesArticle[article.getId].getImageUrl }}" class="html5lightbox" data-group="setimg">
                                    <h5>{{ article.getTitle }}</h5>
                                </a>
                            </div>
						{% endfor %}
					</div>
	                    {% include "partials/paging.tpl" %}
	            </div>
			</section>
		</div>
	</div>
		
</section><!-- #page-header -->
{% include 'partials/partner.tpl' %}
{% endblock %}
{% block custom_js %}
{% endblock custom_js %}
