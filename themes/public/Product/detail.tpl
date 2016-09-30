{% extends 'layout.tpl' %}

{% block custom_css %}
<link href="{{ PUBLIC_ASSETS_URL }}css/flexslider.css" rel="stylesheet" />
{% endblock custom_css %}

{% block body %}
<div class="single">
    <div class="container">
        <div class="col-md-9">
            <div class="col-md-5 grid">
                <div class="flexslider">
                    <ul class="slides">
                    {% for img in productImgs %}
                        <li data-thumb="{{ img.getImageThumbUrl(100, 140, 2) }}">
                            <div class="thumb-image">
                                <img src="{{ img.getImageUrl }}" data-imagezoom="true" class="img-responsive" alt="{{ img.getData('alt') }}">
                            </div>
                        </li>
                    {% endfor %}
                    </ul>
                </div>
            </div><!-- .col-md-5.grid -->

            <div class="col-md-7 single-top-in">
                <div class="single-para">
                    <h1>{{ product.getTitle }}</h1>
                    <p>{{ product.getDescription }}</p>
                    <label class="add-to item_price">{{ product.getSalesPrice | number_format }}<i>{% lang global_currency_default = 'đ' %}</i></label>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                        <tr>
                            <th>Giới tính</th>
                            <td>
                                {% for gender in product.attribute('gender') %}
                                    <span class="label label-default">
                                        {{ gender.getTitle }}
                                    </span>
                                {% endfor %}
                            </td>
                        </tr>
                        <tr>
                            <th>Màu sắc</th>
                            <td>
                                {% for color in product.attribute('color') %}
                                    <p>
                                        <span class="badge" style="background:{{ color.getValue }}">&nbsp;</span>&nbsp;{{ color.getTitle }}
                                    </p>
                                {% endfor %}
                            </td>
                        </tr>
                        </table>
                    </div>
                    {% if productDetailAttributes is not empty %}
                        <div class="table-responsive">
                            <table class="table table-bordered">
                            {% for attrId, attr in productDetailAttributes %}
                                <tr>
                                    <th>{{ attr.getTitle }}</th>
                                    <td>
                                        {% if productAttributeValues[attrId] %}
                                            {{ productAttributeValues[attrId] | raw }}
                                        {% elseif listAttributeTypes[attr.getType] == 'color' %}
                                            {% for item in productAttributeItems %}
                                                {% if item.getAttributeId == attrId %}
                                                    <p>
                                                        <span class="badge" style="background:{{ item.getValue }}">&nbsp;</span>&nbsp;{{ item.getTitle }}
                                                    </p>
                                                {% endif %}
                                            {% endfor %}
                                        {% else %}
                                            {% for item in productAttributeItems %}
                                                {% if item.getAttributeId == attrId %}
                                                    <label class="label label-default">{{ item.getTitle }}</label>
                                                {% endif %}
                                            {% endfor %}
                                        {% endif %}
                                    </td>
                                </tr>
                            {% endfor %}
                            </table>
                        </div>
                    {% endif %}

                    <div class="form-group">
                        <input id="input_add_cart" class="form-control" type="text" value="1">
                    </div>
                    <div class="form-group">
                        <a id="add_cart" href="#" class="btn btn-success">
                            <i class="fa fa-cart-plus" aria-hidden="true"></i> {% lang cart_add = 'Cho vào giỏ hàng' %}
                        </a>
                    </div>

                    <div class="buy-like">
                        <a href="{{ BASE_URL }}cart/add/{{ product.getId }}" title="{% lang product_buy_now_title = 'Mua ngay sản phẩm này' %}" class="btn btn-primary">
                            <i class="fa fa-cart-plus" aria-hidden="true"></i> {% lang product_buy_now = 'Mua ngay' %}
                        </a>
                        {% if productNotLike and userLogined %}
                            <a href="{{ MODULE_URL }}addObject/User/{{ userLogined.getId }}/{{ product.getId }}" class="btn btn-warning">
                                <i class="fa fa-heart" aria-hidden="true"></i> {% lang global_like = 'Thích' %}
                            </a>
                        {% endif %}
                    </div><!-- .buy-like -->
                </div><!-- .single-para -->
            </div><!-- .col-md-7.single-top-in -->

            <div class="clearfix"></div>

            <div class="panel panel-info" style="margin-top: 15px">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        {{ LANG.t('product_info',' Thông tin sản phẩm') }}
                    </h3>
                </div>
                <div class="panel-body">{{ product.getContent | raw }}</div>
            </div>

            <div class="content-top1">
                {% for productId,product in relatedProducts %}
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
            </div><!-- .content-top1 -->
        </div><!-- .col-md-9 -->

        <div class="col-md-3 product-bottom">
            {% include 'Product/sidebar.tpl' %}
        </div>

        <div class="clearfix"></div>
    </div><!-- .container -->
</div><!-- .single -->

{% endblock body %}

{% block custom_js %}
<script src="{{ PUBLIC_ASSETS_URL }}js/jquery.flexslider.js" type="text/javascript"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/imagezoom.js" type="text/javascript"></script>
<script src="{{ VENDOR_THEME_URL }}bootstrap-number-input/bootstrap-number-input.js" type="text/javascript"></script>
<script type="text/javascript">
$(document).ready(function(){
    $('.flexslider').flexslider({
        animation: "slide",
        controlNav: "thumbnails"
    });

    $('#input_add_cart').bootstrapNumber();

    $('#add_cart').click(function(e){
        e.preventDefault();

        location.href = '{{ BASE_URL }}cart/add/{{ product.getId }}/' + $('#input_add_cart').val();
    });
});
</script>
{% endblock custom_js %}

