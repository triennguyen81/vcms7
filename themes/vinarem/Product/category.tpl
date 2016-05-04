{% extends 'layout.tpl' %}

{% block custom_css %}

{% endblock custom_css %}

{% block body %}
<section id="main-page">
	<div class="container">
		<div class="row">
			<div class="col-md-3"><!--col-3-->
			  	 {% include 'partials/sidebar.tpl' %}
		  	</div><!--end col -3-->
			<div class="col-md-9">
				<section class="block"><!--block-->
					<h2>{{ cate.getTitle }}</h2>
					<div class="editor">
						{{cate.getIntro }}
					</div>
					<div class="morebt">
						<span id="viewmore">{{ LANG.t('product_view_all_conttent_cate','Xem tất cả nội dung') }}<i class="fa fa-plus-square"></i></span>
					</div>

					<div class="row">
					{% for product in list %}
						<div class="col-md-3 col-sm-4">
							<div class="item">
								<a href="{{product.getItemSlug}}">
									<img class="img-responsive" src="{{ listFiles[product.getId].getImageThumbUrl(600, 400, 2) }}">
									<h3>{{ product.getTitle }}</h3>
								</a>
							</div>
						</div>
					{% endfor %}
					</div><!--row-->
				</section><!--end bloock-->
			</div>
		</div>
	</div>
</section>
<script>
	$('#viewmore').click(function(){
		if(!$(this).hasClass('active')){
			$(this).addClass("active");
			$(this).html("Thu gọn nội dung <i class='fa fa-minus-square'></i>");
			$(".block > .editor").css("height", "auto");
		}else{
			$(this).removeClass("active");
			$(this).html("Xem tất cả nội dung <i class='fa fa-plus-square'></i>");
			$(".block > .editor").css("height", "100px");
		}
	});

</script>

{% endblock body %}

{% block custom_js %}
{% include 'partials/sidebar_js.tpl' %}
{% endblock custom_js %}