{% extends 'layout.tpl' %}

{% block body %}

<div id="main" role="main">
    <div class="banner-slider">
        <div class="banner-slider img-banner">
            <img src="{{ PUBLIC_ASSETS_URL }}img/bk-about.jpg" alt="">
        </div>
    </div>
    <!--end banner slider-->

    <!--breadrumd-->
    <section class="container">
        {% include 'partials/breadcrumb.tpl' %}
        <div class="content-about">
			<div class="title-banner-page">
				<h3>{{ LANG.t('product_search_page_title_tag','Tìm sản phẩm') }}</h3>
			</div>
            <div class="row">
            {% if err %}
                <div class="alert alert-info" role="alert">
                    <i class="fa fa-info-circle" style="margin-right: 20px"></i>{{err}}
                </div>
            {% else %}
				{% if listProduct is empty %}
					<div class="alert alert-info" role="alert">
						<i class="fa fa-info-circle" style="margin-right: 20px"></i>{% lang product_search_result_empty = "Không có sản phẩm nào phù hợp với từ khóa tìm kiếm." %}
					</div>
				{% else %}
                    <section class="container">
    					<div class="alert alert-success" role="alert">
    						<h4>
    							<i class="fa fa-check-circle" style="margin-right: 20px"></i>{% lang product_search_result = "Có %s sản phẩm phù hợp với từ khóa" listProduct|length %} <span class="label label-default">{{ productSearchKeyword }}</span>
    						</h4>
    					</div>
                    </section>
				{% endif %}
            {%endif%}
            <div class="list-cat-product">
                <div class="row">
				{% for productId,product in listProduct %}
				<div class="col-md-6">
                    <div class="item-cat-product">
                        <div class="wrap-img">
                            <a href="{{ BASE_URL }}{{ product.getItemSlug }}">
                                <div class="above">
                                    <img src="{{ listFilesProduct[productId].getImageThumbUrl(243, 181, 2) }}" alt="{{ product.getTitle }}">
                                </div>
                                <div class="behind">
                                    <img src="{{ PUBLIC_ASSETS_URL }}img/icon-search.png" alt="">
                                </div>
                            </a>
                        </div>
                        <div class="content-item-cat-product">
                            <a href="{{ BASE_URL }}{{ product.getItemSlug }}"><h5>{{ product.getTitle }}</h5></a>
                            <p>{{ LANG.t('product_MSP',' Mã sản phẩm:') }} <span>{{ product.getCode }}</span> </p>
                            <h3>{{ product.getPrice | number_format }} {{ LANG.t('product_unit',' VND') }}</h3>
                            <h6>{{ product.getDiscountPrice | number_format }} {{ LANG.t('product_unit',' VND') }}</h6>
                            <div class="product-compare">
                                <div class="pull-left">
                                    <div class="checkbox">
                                        <label>
                                          <input type="checkbox"> {% lang product_choose_compare = "Chọn để so sánh" %}
                                        </label>
                                    </div>
                                </div>
                                <div class="pull-right">
                                    <a href="{{ BASE_URL }}{{ product.getItemSlug }}">{% lang product_view_detail = "Xem chi tiết" %}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
				{% endfor %}
            </div></div>
			</div><!-- .row -->

			{% include 'partials/paging.tpl' %}

        </div>
    </section>

</div>
{% include 'partials/partner.tpl' %}
{% endblock body %}
