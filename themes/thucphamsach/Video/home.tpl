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
				<div class="list-procate product">
					<div class="title">
						<h3>{{ LANG.t('video_image_title',' Video ') }}</h3>
					</div>
					<div class="content-list-procate">
						<div class="row">
						{% for list in articles %}
							<div class="col-md-4 ">
								<div class="item-video">
									<a href="{{ list.getItemSlug }}">
										<div class="image">
											<img src="{{ listFiles[list.getId].getImageThumbUrl(270, 168, 2) }}">
										</div>
									</a>
									<a href="">
									<div class="content">
										<h5>{{ list.getTitle }}</h5>
									</div>
									</a>
								</div>
							</div>
						{% endfor %}

						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

</section><!-- #main-page -->

{% endblock %}

{% block custom_js %}

{% endblock custom_js %}

