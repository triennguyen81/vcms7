{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<section id="main-page">
	<div class="container">
		<div class="row">
			<div id="wraper-news">
				{% for item in data %}
				<div class="col-md-3 col-sm-6">
					<div class="item">
						<div class="img-news">
							<a href="{{ BASE_URL }}{{ item.getItemSlug }}" title="">
								<img class="img-responsive" src="{{ listFiles[item.getId].getImageURL }}">
							</a>
							<div class="date">
								<p>Tháng {{item.getDate[5:2]}}</p>
								<span>{{item.getDate[8:2]}}</span>
								<p>{{item.getDate[:4]}}</p>
							</div>
						</div>
						<a href="{{ BASE_URL }}{{ item.getItemSlug }}"><h3>{{item.getTitle}}</h3></a>
						<p>{{item.getIntro[:110]}}...</p>
						<a href="{{ BASE_URL }}{{ item.getItemSlug }}">Chi tiết <i class="fa fa-angle-double-right"></i></a>
					</div>
				</div>
				{% endfor %}
			</div>
		</div>
	</div>
</section>
{% endblock %}
