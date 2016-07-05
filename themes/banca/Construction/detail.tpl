{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}

<section id="main-page">
	<div class="container">
		<div class="row">
			<h2 class="title-construc">{{ data.getTitle }}</h2>
			<div class="fotorama"
			     data-nav="thumbs"
			      data-allowfullscreen="true">
			{% for gl in listArticleFiles %}
			  <img src="{{ gl.getImageUrl }}">
			{% endfor %}

			</div>
			<div class="editor">{{ data.getContent | raw}}</div>
		</div>
		{% if listProducts %}
		<section id="relate-product">
            <div class="relate-title">
                <h3>{{ LANG.t('construction_product_relate_title','Sản phẩm đã ứng dụng') }}</h3>
                <hr/>
            </div>
            <div class="clearfix"></div>
            <section class="block"><!--block-->
                <div class="row">
                {% for product in listProducts %}
                    <div class="col-md-3 col-sm-4">
                        <div class="item">
                            <a href="{{product.getItemSlug}}">
                                <img class="img-responsive" src="{{ listFilesProducts[product.getId].getImageThumbUrl(600, 400, 2) }}">
                                <h3>{{ product.getTitle }}</h3>
                            </a>
                        </div>
                    </div>
                {% endfor %}
                </div><!--row-->
            </section><!--end bloock-->
        </section>
        {% endif %}
	</div>
</section>

{% endblock %}
{% block custom_js %}
{% endblock custom_js %}
