{% extends 'layout.tpl' %}

{% block body %}
<section class="products">
    <div class="container">
		<h1>{% lang product_filter_title_tag = 'Lọc sản phẩm' %}</h1>
		<div class="col-md-9">
			<div class="content-top1">
				{% if listProduct is empty %}
					<div class="alert alert-info" role="alert">
						<i class="fa fa-info-circle" style="margin-right: 20px"></i>{% lang product_filter_not_match = 'Không có sản phẩm nào phù hợp với điều kiện lọc.' %}
					</div>
				{% else %}
					<div class="alert alert-success" role="alert">
						<h4>
							<i class="fa fa-check-circle" style="margin-right: 20px"></i>{{ successFilterMsg }}
						</h4>
					</div>
				{% endif %}

				{% for productId,product in listProduct %}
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
		</div><!-- .col-md-9 -->

		<div class="col-md-3 product-bottom">
			{% include 'Product/sidebar.tpl' %}
		</div>

		<div class="clearfix"></div>
	</div><!-- .container -->
</section><!-- .products -->

{% endblock body %}