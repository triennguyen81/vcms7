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
							<div class="col-md-3 list-library-advisory">
	                            <div class="item">
	                                <a href="{{ article.getItemSlug }}"><img src="{{ listFilesArticle[article.getId].getImageThumbUrl(263, 196, 2) }}" alt=""></a>
	                                <div class="content-item-question">
	                                    <a href="{{ article.getItemSlug }}"><h4>{{ article.getTitle }}</h4></a>
	                                    <img src="{{ PUBLIC_ASSETS_URL }}img/bor-question.png" alt="">
	                                    <p>{{ article.getIntro [0:100]}}...</p>
	                                    <div class="see-detail">
	                                        <a href="{{ article.getItemSlug }}">{% lang library_more = 'Xem chi tiết' %}</a>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>
						{% endfor %}
					</div>
					<div class="paging">
	                    {% include "partials/paging.tpl" %}
	                </div>
	            </div>
			</section>
		</div>
	</div>
		
</section><!-- #page-header -->
{% include 'partials/partner.tpl' %}
{% endblock %}
{% block custom_js %}
{% endblock custom_js %}
