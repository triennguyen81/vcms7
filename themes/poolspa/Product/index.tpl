{% extends 'layout.tpl' %}

{% block custom_css %}

{% endblock custom_css %}

{% block body %}
<section id="main-page">
	<div id="main" role="main">
        <div class="banner-slider">
            {% include 'partials/banner.tpl' %}
        </div>
        <!--end banner slider-->

        <!--breadrumd-->
        <section class="container">
            {% include 'partials/breadcrumb.tpl' %}

            <div class="content-about">
                <div class="title title-product">
                    <h3>{{ LANG.t('product_title',' Danh mục Sản phẩm') }}</h3>
                    <img src="{{ PUBLIC_ASSETS_URL }}img/border-bot-title.png" alt="">
                </div>

                <div class="main-content title-product">
                    {% include 'partials/price.tpl' %}
                    <div class="list-product">
                        <div class="row">
	                        {% for cateProduct in cateProducts %}
		                        {% if cateProduct.getLevel == 0 %}
		                            <div class="col-md-3 item-product">
		                                <div class="img-product">
		                                    <a href="{{ BASE_URL }}{{ cateProduct.getItemSlug }}">
		                                        <img src="{{ listFilesCateProducts[cateProduct.getId].getImageThumbUrl(263, 162, 2) }}" alt="{{ cateProduct.getTitle }}">
		                                    </a>
		                                </div>
		                                <h5><a href="{{ BASE_URL }}{{ cateProduct.getItemSlug }}">{{ cateProduct.getTitle }}</a></h5>
		                            </div>
		                        {% endif %}
	                        {% endfor %}
                        </div>
                        {# include 'partials/paging.tpl' #}
                    </div>
                </div>
            </div>
        </section>

    </div>
</section>
{% include 'partials/partner.tpl' %}
{% endblock body %}

{% block custom_js %}

{% endblock custom_js %}
