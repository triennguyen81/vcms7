{% extends 'layout.tpl' %}

{% block custom_css %}
{% endblock custom_css %}

{% block body %}
<section id="main-page">
	{% include 'partials/banner_page.tpl' %}
	<section class="container">
		<div class="row">
			<div class="col-md-3">
				{% include 'partials/sidebar.tpl' %} 
			</div>
			<div class="col-md-9">
				<div class="news-cate">
				{% for listCate in cate %}
					<div class="title">
						<a href="{{ listCate.getItemSlug }}"><h4>{{ listCate.getTitle }}</h4></a>
						<p>{{ listCate.getIntro }}</p>
					</div>
					<div class="list-news">
						<div class="row">
						{% set i = 0 %}
						{% set itemFirst = listFileCate[listCate.getId]|first %}
							<div class="col-md-5">
								<div class="item-news">
									<a class="img" href="{{ itemFirst.getItemSlug }}">
										<img src="{{ listFiles[itemFirst.getId].getImageThumbUrl(370, 230, 2) }}" alt="">
									</a>
									<div class="content-item-news">
										<a href="{{ item.getItemSlug }}"><h4>{{ itemFirst.getTitle }}</h4></a>
										<p>{{ itemFirst.getIntro [0:100]}}... </p>
										<a class="view-more" href="{{ itemFirst.getItemSlug }}"><i class="fa fa-caret-right" aria-hidden="true"></i> Xem thêm</a>
									</div>
								</div>
							</div>
							<div class="col-md-7">
								<div class="owl-carousel owl-theme owl-list-news">
								{% set key =0 %}
								{% for item in listFileCate[listCate.getId] %}
								{% if item.getId != itemFirst.getId  %}
								{% set key=key +1 %}		
									{% if key==1 %}
									<div class="item">		
									{% endif %}
									
									<!-- <div class="item-news">
										<a class="img" href="">
											<img src="{{ listFilesProduct[item.getId].getImageThumbUrl(167, 119, 2) }}" alt="{{ key }}">
										</a>
										<div class="content-item-news">
											<a href="{{ item.getItemSlug }}"><h4>{{ item.getTitle }}</h4></a>
											<p>{{ item.getIntro [0:100]}}... </p>
											<a class="view-more" href="{{ item.getItemSlug }}"><i class="fa fa-caret-right" aria-hidden="true"></i> Xem thêm</a>
										</div>
									</div> -->
									{% if key%3==0 %}
									</div>	
									<div class="item">	
									{% endif %}	
								{% endif %}
								{% endfor %}
									
									</div> 
								</div>
							</div>	
						
						</div>
					</div>
				{% endfor %}
				</div>
			</div>
		</div>
	</section>

</section><!-- #main-page -->

{% endblock body %}

{% block custom_js %}
{#<script type="text/javascript">

</script>#}
{% endblock custom_js %}