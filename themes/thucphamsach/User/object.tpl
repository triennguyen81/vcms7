{% extends 'layout.tpl' %}

{% block custom_css %}
<style type="text/css">

</style>
{% endblock custom_css %}

{% block body %}

<section class="detail-page">
	<div class="main-home">
		<div class="banner-page">
			<img src="{{ PUBLIC_ASSETS_URL }}img/banner-page.png" alt="">
			<div class="title-banner-page">
				<h3>{% lang product_like = 'Sản phẩm yêu thích' %}</h3>
			</div>
		</div>
		<section class="container">
			{% include 'partials/breadcrumb.tpl' %}

			<div class="main-account">
				<div class="row">
					<div class="col-md-3">
						{% include 'User/sidebar.tpl' %}
					</div> <!-- end col-md-2 title-recruitment -->

					<div class="col-md-9">
					{% if listObjects is not empty %}
						<div class="table-responsive">
							<table class="table table-bordered">
								<thead>
									<tr>
										<th>#</th>
										<th>{% lang global_name = 'Tên' %}</th>
										<th>{% lang global_image = 'Hình ảnh' %}</th>
										<th>{% lang global_price = 'Giá' %}</th>
										<th>{% lang global_delete = 'Xóa' %}</th>
									</tr>
								</thead>
								<tbody>
								{% for objId,obj in listObjects %}
									<tr>
										<td>
											<a href="{{ obj.getItemSlug }}" title="{{ obj.getTitle }}" target="_blank">
												{{ obj.getId }}
											</a>
										</td>
										<td>
											<a href="{{ obj.getItemSlug }}" title="{{ obj.getTitle }}" target="_blank">
												{{ obj.getTitle }}
											</a>
										</td>
										<td>
											{% if listObjectFiles[objId].getImageUrl %}
												<a href="{{ obj.getItemSlug }}" title="{{ obj.getTitle }}" target="_blank">
													<img src="{{ listObjectFiles[objId].getImageUrl }}" alt="{{ obj.getTitle }}" class="img-responsive" style="max-width: 150px">
												</a>
											{% endif %}
										</td>
										<td>
											<strong class="text-danger">{{ obj.getPrice | number_format }} {{ SETTING.s('currency_main', 'VND') }}</strong>
										</td>
										<td>
											<a href="{{ MODULE_URL }}objectDelete/{{ obj.getId }}" class="btn btn-danger" title="{% lang product_like_remove = 'Xóa sản phẩm này khỏi danh sách yêu thích' %}">
												<i class="fa fa-remove"></i>
											</a>
										</td>
									</tr>
								{% endfor %}
								</tbody>
							</table>
						</div><!-- .table-responsive -->
					{% else %}
						<div class="alert alert-info" role="alert">
							<i class="fa fa-info-circle" style="margin-right: 20px"></i>{% lang product_like_empty_list = 'Chưa có sản phẩm yêu thích nào.' %}
						</div>
					{% endif %}
					</div><!-- .col-md-9 -->
				</div><!-- .row -->
			</div><!-- .main-account -->
		</section><!-- .container -->
	</div><!-- .main-home -->
</section><!-- #detail-page -->

{% endblock body %}

{% block custom_js %}
{#<script type="text/javascript">
$(document).ready(function(){

});
</script>#}
{% endblock custom_js %}