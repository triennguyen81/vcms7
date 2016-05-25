<<<<<<< HEAD
{% extends 'layout.tpl' %}

{% block custom_css %}
<style type="text/css">
.clip-each, .clip-each:after {
    -webkit-clip-path: polygon(15% 15%, 50% 0, 85% 15%, 100% 50%, 85% 85%, 50% 100%, 15% 85%, 0 50%);
    clip-path: polygon(15% 15%, 50% 0, 85% 15%, 100% 50%, 85% 85%, 50% 100%, 15% 85%, 0 50%);
    clip-path: url("#octagon-clip");
}
</style>
{% endblock custom_css %}

{% block breadcrumb %}
{% endblock %}

{% block body %}
<section id="banner"><!--banner-->
    <ul id="slippry-demo">
    {% for banner in banners %}
		<li>
			<a><img src="{{ banner.getImageUrl }}"/></a>
		</li>
    {% endfor %}
    </ul>
</section><!--end banner-->

<img class="bgban img-responsive" src="{{PUBLIC_ASSETS_URL}}img/bg-bottomslide.png"/>

<section id="cate"><!--cate-->
	<div class="container">
		<div class="owl-carousel-cate owl-theme"><!--slide carousel-->
			{% for cate in cateProducts %}
				{% if cate.getLevel == 0 %}
					<div class="item"><!--item-->
		                <div class="clip-wrap">
			                    <div class="clip-each border-style-thin bg"></div>
			                    <a class="link_pr" href="{{ BASE_URL }}{{ cate.getPath }}">
				                    <div class="clip-each border-style-thin bgorange"></div>

				                    <div class="clip-each img">
				                        <img src="{{ listFiles[cate.getId].getImageThumbUrl(600, 400) }}">
				                    </div>

		                        	<img class="add" src="http://vstatic.net/vinarem/img/add.png">
		                        </a>
		                </div>
		                <svg class="clip-svg">
		                    <defs>
		                        <clipPath id="octagon-clip" clipPathUnits="objectBoundingBox">
		                            <polygon points="0.15 0.15, 0.5 0, 0.85 0.15, 1 0.5, 0.85 0.85, 0.5 1, 0.15 0.85, 0 0.5"></polygon>
		                        </clipPath>
		                    </defs>
		                </svg>
		                <h3 class="itemintro">

		                    <a class="aitem" href="{{ BASE_URL }}{{ cate.getPath }}">{{ cate.getTitle }}</a>

		                </h3>
					</div><!--end item-->
				{% endif %}
			{% endfor %}
		</div><!--end caroulsel-->
	</div>
</section><!--cate-->

<section id="special"><!--speacial-->
	<div class="container">
		<h2>{{ LANG.t('home_producthot','Sản phẩm nổi bật') }}</h2>
		<div class="row">
			{% for special in specials %}
			<div class="col-md5">
				<a href="{{ BASE_URL }}{{ special.getItemSlug }}">
					<img class="img-responsive" src="{{ listFilesSpecials[special.getId].getImageThumbUrl(600, 400, 2) }}">
					<h3>{{ special.getTitle }}</h3>
				</a>
				<img class="img-responsive" src="{{PUBLIC_ASSETS_URL}}img/bg_bottompro.png">
			</div>
			{% endfor %}
			<div class="col-md-12">
				<a id="more" href="{{ BASE_URL }}product">
					<i class="fa fa-sign-in"></i>{{ LANG.t('home_all_product',' Tất cả sản phẩm') }}
				</a>
			</div>
		</div>
	</div>
</section><!--end speacial-->

<section id="partner"><!--partner-->
	<div class="container">
		<h2>Đối tác</h2>
		<div class="row">
			<div class="col-md-12">
				<div class="owl-carousel owl-theme"><!--slide carousel-->
				{% for partner in partners %}
			     	<div class="item">
				 		<img class="img-responsive" src="{{ partner.getImageUrl }}">
					</div>
			    {% endfor %}
				</div><!--end slide carousel-->
			</div>
		</div>
	</div>
</section><!--end partner-->

{% endblock body %}

{% block custom_js %}
<script type="text/javascript">
jQuery(document).ready(function($){
	$(".owl-carousel").owlCarousel({
		items: 10,
		autoPlay: 4000,
		autoplayTimeout:200,
		slideSpeed : 200,
		itemsCustom : [
			[0, 3],
			[450, 5],
			[600, 6],
			[700, 6],
			[1000, 9],
			[1100, 9],
		],
	});

	$(".owl-carousel-cate").owlCarousel({
		items: 4,
		navigation: false,
		pagination : false,
		autoPlay: 4000,
		itemsCustom : [
			[0, 1],
			[450, 1],
			[600, 2],
			[700, 3],
			[1000, 3],
			[1100, 4],
		],
	});


	$('#slippry-demo').slippry();
});
</script>
=======
{% extends 'layout.tpl' %}

{% block custom_css %}
<style type="text/css">
.clip-each, .clip-each:after {
    -webkit-clip-path: polygon(15% 15%, 50% 0, 85% 15%, 100% 50%, 85% 85%, 50% 100%, 15% 85%, 0 50%);
    clip-path: polygon(15% 15%, 50% 0, 85% 15%, 100% 50%, 85% 85%, 50% 100%, 15% 85%, 0 50%);
    clip-path: url("#octagon-clip");
}
</style>
{% endblock custom_css %}

{% block breadcrumb %}
{% endblock %}

{% block body %}
<section id="banner"><!--banner-->
    <ul id="slippry-demo">
    {% for banner in banners %}
		<li>
			<a><img src="{{ banner.getImageUrl }}"/></a>
		</li>
    {% endfor %}
    </ul>
</section><!--end banner-->

<img class="bgban img-responsive" src="{{PUBLIC_ASSETS_URL}}img/bg-bottomslide.png"/>

<section id="cate"><!--cate-->
	<div class="container">
		<div class="owl-carousel-cate owl-theme"><!--slide carousel-->
			{% for cate in cateProducts %}
				{% if cate.getLevel == 0 %}
					<div class="item"><!--item-->
		                <div class="clip-wrap">
			                    <div class="clip-each border-style-thin bg"></div>
			                    <a class="link_pr" href="{{ BASE_URL }}{{ cate.getPath }}">
				                    <div class="clip-each border-style-thin bgorange"></div>

				                    <div class="clip-each img">
				                        <img src="{{ listFiles[cate.getId].getImageThumbUrl(600, 400) }}">
				                    </div>

		                        	<img class="add" src="http://vstatic.net/vinarem/img/add.png">
		                        </a>
		                </div>
		                <svg class="clip-svg">
		                    <defs>
		                        <clipPath id="octagon-clip" clipPathUnits="objectBoundingBox">
		                            <polygon points="0.15 0.15, 0.5 0, 0.85 0.15, 1 0.5, 0.85 0.85, 0.5 1, 0.15 0.85, 0 0.5"></polygon>
		                        </clipPath>
		                    </defs>
		                </svg>
		                <h3 class="itemintro">

		                    <a class="aitem" href="{{ BASE_URL }}{{ cate.getPath }}">{{ cate.getTitle }}</a>

		                </h3>
					</div><!--end item-->
				{% endif %}
			{% endfor %}
		</div><!--end caroulsel-->
	</div>
</section><!--cate-->

<section id="special"><!--speacial-->
	<div class="container">
		<h2>{{ LANG.t('home_producthot','Sản phẩm nổi bật') }}</h2>
		<div class="row">
			{% for special in specials %}
			<div class="col-md5">
				<a href="{{ BASE_URL }}{{ special.getItemSlug }}">
					<img class="img-responsive" src="{{ listFilesSpecials[special.getId].getImageThumbUrl(600, 465, 2) }}">
					<h3>{{ special.getTitle }}</h3>
				</a>
				<img class="img-responsive" src="{{PUBLIC_ASSETS_URL}}img/bg_bottompro.png">
			</div>
			{% endfor %}
			<div class="col-md-12">
				<a id="more" href="{{ BASE_URL }}product">
					<i class="fa fa-sign-in"></i>{{ LANG.t('home_all_product',' Tất cả sản phẩm') }}
				</a>
			</div>
		</div>
	</div>
</section><!--end speacial-->

<section id="partner"><!--partner-->
	<div class="container">
		<h2>Đối tác</h2>
		<div class="row">
			<div class="col-md-12">
				<div class="owl-carousel owl-theme"><!--slide carousel-->
				{% for partner in partners %}
			     	<div class="item">
				 		<img class="img-responsive" src="{{ partner.getImageUrl }}">
					</div>
			    {% endfor %}
				</div><!--end slide carousel-->
			</div>
		</div>
	</div>
</section><!--end partner-->

{% endblock body %}

{% block custom_js %}
<script type="text/javascript">
jQuery(document).ready(function($){
	$(".owl-carousel").owlCarousel({
		items: 10,
		autoPlay: 4000,
		autoplayTimeout:200,
		slideSpeed : 200,
		itemsCustom : [
			[0, 3],
			[450, 5],
			[600, 6],
			[700, 6],
			[1000, 9],
			[1100, 9],
		],
	});

	$(".owl-carousel-cate").owlCarousel({
		items: 4,
		navigation: false,
		pagination : false,
		autoPlay: 4000,
		itemsCustom : [
			[0, 1],
			[450, 1],
			[600, 2],
			[700, 3],
			[1000, 3],
			[1100, 4],
		],
	});


	$('#slippry-demo').slippry();
});
</script>
>>>>>>> 64722b36a35888b47a721b046d85af430aa1a85f
{% endblock custom_js %}