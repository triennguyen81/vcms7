
<section class="detail-page sidebar-news">
	<div class="title">
		<h4>{{ LANG.t('sidebar_pro_detail',' TẤT CẢ DANH MỤC SẢN PHẨM ') }} <i class="fa fa-arrow-circle-down" aria-hidden="true"></i></h4>
	</div>
	<div class="content-sidebar-top" style="display: none">
		<ul>
			{% for cateProducts in cateProducts %}
				<li><a href="{{ BASE_URL }}{{ cateProducts.getItemSlug }}">{{ cateProducts.getTitle }}</a></li>
			{% endfor %}
		</ul>
	</div>
</section><!-- #detail-page -->