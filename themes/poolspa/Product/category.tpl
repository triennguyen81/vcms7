{% extends 'layout.tpl' %}

{% block custom_css %}

{% endblock custom_css %}

{% block body %}

	{% if childCat %}
		<section id="main-page">
			<div id="main" role="main">
		         <div class="banner-slider" id="slider">
                    <div class="swiper-container">
                        <div class="swiper-wrapper">
                        {% for banner in listCateFile %}
                            {% if banner.getData('representative')!=2 %}
                                <div class="swiper-slide">
                                    <img src="{{ banner.getImageUrl }}">
                                </div>
                            {% endif %}
                        {% endfor %}
                        </div>
                        <!-- Add Pagination -->
                        <!-- Add Arrows -->
                        <div class="swiper-button-next swiper-button-white"></div>
                        <div class="swiper-button-prev swiper-button-white"></div>
                    </div>
                    <img class="bottom-bn" src="{{ PUBLIC_ASSETS_URL }}/img/vien.png">
                </div>
                <!--end banner slider-->

		        <!--breadrumd-->
		        <section class="container">
		            {% include 'partials/breadcrumb.tpl' %}

		            <div class="content-about">
		                <div class="title title-product">
		                    <h3>{{ cateName.getTitle }}</h3>
		                    <img src="{{ PUBLIC_ASSETS_URL }}img/border-bot-title.png" alt="">
		                </div>

		                <div class="main-content title-product">
		                    {% include 'partials/price.tpl' %}
		                    <div class="content-detail">
	                            <div class="img-detail">
	                                <img src="{{cateFile[cateName.getId].getImageThumbUrl(364,228,2)}}" alt="">
	                            </div>
	                            <div class="content-img-detail">
	                                {{cateName.getIntro | raw}}
	                            </div>
	                        </div>
		                    <div class="list-product">
                             <div class="title-cat-product">
                                <h5>{{ LANG.t('product_cat_title','Danh mục sản phẩm') }}</h5>
                            </div>
		                        <div class="row">
			                        {% for childCat in childCat %}
				                        {% if cateProduct.getLevel == 0 %}
				                            <div class="col-md-3 item-product">
				                                <div class="img-product">
				                                    <a href="{{ BASE_URL }}{{ childCat.getItemSlug }}">
				                                        <img src="{{ listFilesChildCat[childCat.getId].getImageThumbUrl(263, 162, 2) }}" alt="{{ childCat.getTitle }}">
				                                    </a>
				                                </div>
				                                <h5>{{ childCat.getTitle }}</h5>
				                            </div>
				                        {% endif %}
			                        {% endfor %}
		                        </div>
		                    </div>
		                </div>
		            </div>
		        </section>

		    </div>
		</section>
	{% else %}
		<div id="main" role="main">
             <div class="banner-slider" id="slider">
                <div class="swiper-container">
                    <div class="swiper-wrapper">
                    {% for banner in listCateFile %}
                        {% if banner.getData('representative')!=2 %}
                        <div class="swiper-slide">
                            <img src="{{ banner.getImageUrl }}">
                        </div>
                        {%endif%}
                    {% endfor %}
                    </div>
                    <!-- Add Pagination -->
                    <!-- Add Arrows -->
                    <div class="swiper-button-next swiper-button-white"></div>
                    <div class="swiper-button-prev swiper-button-white"></div>
                </div>
                <img class="bottom-bn" src="{{ PUBLIC_ASSETS_URL }}/img/vien.png">
            </div>
            <!--end banner slider-->

            <!--breadrumd-->
            <section class="container">
                {% include 'partials/breadcrumb.tpl' %}

                <div class="content-about content-product">
                    <div class="title title-product">
                        <h3>{{ cate.getTitle }}</h3>
                        <img src="{{ PUBLIC_ASSETS_URL }}img/border-bot-title.png" alt="">
                    </div>
                    <!-- filter-->
                    <br/> <br/>
                    <div class="content-detail">
                        <div class="img-detail">
                            <img src="{{cateFile[cate.getId].getImageThumbUrl(364,228,2)}}" alt="">
                        </div>
                        <div class="content-img-detail">
                            {{cate.getContent | raw}}
                        </div>
                    </div>
                    <br/> <br/>
                    <div class="filter">
                        <div class="title-filter">
                            <h5>{{ LANG.t('product_filter_title',' Bộ lọc sản phẩm') }}</h5>
                        </div>
                        <div class="row form-filter">
                            <form method="POST" action="{{ BASE_URL }}product/searchmulti">
                                <div class="col-xs-6 col-md-4 form-group">
                                    <select class="form-control" name="listproduct">
                                    	<option value="0">{{ LANG.t('product_cate_filter','Danh mục sản phẩm') }}</option>
	                                    {% for listCategory in listCategory %}
	                                        <option value="{{ listCategory.getId }}">{% if listCategory.getLevel==1%} --- {%endif%}{{ listCategory.getTitle }}</option>
	                                    {% endfor %}
                                    </select>
                                </div>
                                <div class="col-xs-6 col-md-4 form-group">
                                    <select class="form-control" name="listdistributor">
                                    	<option value="0">{{ LANG.t('product_factory_filter','Nhà sản xuất') }}</option>
	                                    {% for listDistributor in listDistributor %}
	                                        <option value="{{ listDistributor.getId }}">{{ listDistributor.getTitle }}</option>
	                                    {% endfor %}
                                    </select>
                                </div>
                                <div class="col-xs-6 col-md-4 form-group">
                                    <select class="form-control" name="listprice">
                                    	<option value="0">{{ LANG.t('product_price_filter','Khoản giá') }}</option>
	                                    {% for price in listPrice %}
                                            {% set arrPrice = price.getTitle|split('-') %}
	                                        <option value="{{ price.getTitle }}">
                                                {{ arrPrice.0 | number_format }} - {{ arrPrice.1 | number_format }}
                                            </option>
	                                    {% endfor %}
                                    </select>
                                </div>
                                <div class="col-xs-12 col-md-12 form-group">
                                    <button type="submit" class="btn btn-default"><i class="fa fa-filter"></i>{{ LANG.t('product_search_for',' Tìm kiếm') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="compare-product">
                        <div class="pull-left">
                            <a href="{{ BASE_URL }}product/compare"><img src="{{ PUBLIC_ASSETS_URL }}img/compare.png" alt="">{{ LANG.t('product_compare',' So sánh sản phẩm') }}</a>
                            <p>{{ LANG.t('product_compare_content',' Hãy lựa chọn tối đa 3 sản phẩm để so sánh') }}</p>
                        </div>
                        <div class="title-product">
                            {% include 'partials/price.tpl' %}
                        </div>
                    </div>

                    <div class="list-cat-product">
                        <div class="row">
                        {% for ls in list %}
                            <div class="col-md-6">
                                <div class="item-cat-product">
                                    <div class="wrap-img">
                                        <a href="{{ ROOT_URL }}{{ ls.getItemSlug }}">
                                            <div class="above">
                                                <img src="{{ listFiles[ls.getId].getImageThumbUrl(243, 181, 2) }}" alt="{{ childCat.getTitle }}">
                                                {% if ls.getDiscountPrice > 0 and ls.getDiscountPrice < ls.getPrice %}
                                                    <div class="sale">
                                                     -{{ (100-(ls.getDiscountPrice*100)/ls.getPrice)|number_format(0,',','.') }}%
                                                    </div>
                                                {% endif %}
                                            </div>
                                            <div class="behind">
                                                <img src="{{ PUBLIC_ASSETS_URL }}img/icon-search.png" alt="">
                                            </div>
                                        </a>
                                    </div>
                                    <div class="content-item-cat-product">
                                        <a href="{{ BASE_URL }}{{ ls.getItemSlug }}"><h5>{{ ls.getTitle }}</h5></a>
                                        <p>{{ LANG.t('product_MSP',' Mã sản phẩm:') }} <span>{{ ls.getCode }}</span> </p>
                                        <h3>{{ ls.getDiscountPrice | number_format }} {{ LANG.t('product_unit',' VND') }}</h3>
                                        <h6>{{ ls.getPrice | number_format }} {{ LANG.t('product_unit',' VND') }}</h6>
                                        <div class="product-compare">
                                            <div class="pull-left">
                                                <div class="checkbox">
                                                    <label>
                                                      <input class="compare" id="{{ ls.getId }}" type="checkbox">{{ LANG.t('product_choose',' Chọn để so sánh') }}
                                                    </label>

                                                </div>
                                            </div>
                                            <div class="pull-right">
                                                <a href="{{ BASE_URL }}{{ ls.getItemSlug }}">{{ LANG.t('product_more','Xem chi tiết') }}</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        {% endfor %}
                        </div>
                        {% include 'partials/paging.tpl' %}
                    </div>
                </div>
            </section>

        </div>
	{% endif %}

{% include 'partials/partner.tpl' %}
{% endblock body %}

{% block custom_js %}
<script>
    $(document).ready(function(){
        $(".compare").click(function(){
            var id=$(this).attr('id');
            $.ajax({url: "{{ BASE_URL }}product/createcompare/"+id, success: function(result){
                // ?$(this).parent().parent().find(".resoult").html(result);
                alert(result);
            }});
        });
    });
</script>
{% endblock custom_js %}
