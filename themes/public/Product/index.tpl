{% extends 'layout.tpl' %}

{% block custom_css %}
{% endblock custom_css %}

{% block body %}
<section class="products">
    <div class="container">
		<h1>{{ LANG.t('product_title', 'Sản phẩm') }}</h1>

		<div class="col-md-9">
			<div class="content-top1">
			{% for productId,product in listProducts %}
				<div class="col-md-4 col-md3">
                    <div class="col-md1">
                    {% if listProductImgs[productId].getImageUrl %}
                        <a href="{{ BASE_URL ~ product.getItemSlug }}" title="{{ product.getTitle }}">
                            <img src="{{ listProductImgs[productId].getImageThumbUrl(190, 210, 2) }}" class="img-responsive" alt="{{ product.getTitle }}" />
                        </a>
                    {% endif %}
                        <h2 class="product-title">
                            <a href="{{ BASE_URL ~ product.getItemSlug }}" title="{{ product.getTitle }}">
                                {{ product.getTitle }}
                            </a>
                        </h2>
                        <div class="product-info">
                            <h4 class="sales">{{ product.getSalesPrice | number_format }}<i>{% lang global_currency_default = 'đ' %}</i></h4>
                            {% if product.getBasePrice %}
                                <h4 class="base">{{ product.getBasePrice | number_format }}<i>{% lang global_currency_default = 'đ' %}</i></h4>
                            {% endif %}
                            <a href="#" class="add-cart" title="{% lang cart_label_add = 'Mua hàng' %}">
                                {% lang cart_label_add = 'Mua hàng' %}
                            </a>
                        </div>
                    </div><!-- .col-md1 -->
                </div><!-- .col-md-3.col-md2 -->

                {{ loop.index % 3 ? '' : '<div class="clearfix visible-lg-block visible-md-block"></div>' }}
                {{ loop.index % 2 ? '' : '<div class="clearfix visible-sm-block visible-xs-block"></div>' }}
			{% endfor %}
                <div class="clearfix"></div>
			</div><!-- .content-top1 -->

			{% include 'partials/paging.tpl' %}
		</div><!-- .col-md-9 -->

		<div class="col-md-3 product-bottom">
			{% include 'Product/sidebar.tpl' %}
		</div>

		<div class="clearfix"></div>
	</div><!-- .container -->
</section><!-- .products -->

{% endblock body %}

{% block custom_js %}
<script type="text/javascript">
$(document).ready(function(){

});
</script>
{% endblock custom_js %}