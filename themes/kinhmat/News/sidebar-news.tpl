<section id="sidebar-news">
	<div class="menu-sideber-news">
		<div class="title-sidebar-news">
	         <h4><i class="fa fa-bars"></i> {% lang sidebar_title_news ='Tin tức' %}</h4>
	    </div>
	    <ul class="list-sidebar-news">
	    	{% for cate in listCateNews %}
	        <li><a href="{{ cate.getItemSlug }}">{{ cate.getTitle }}</a></li>
	    	{% endfor %}
	    </ul>
	    <div class="title-product-selling">
	    	<h4>{% lang sidebar_title_product='Sản phẩm bán chạy nhất' %}</h4>
	    </div>
	    <div class="list-product-selling">
	    	<div class="item-product">
				<a href="?p=news-detail">
					<div class="img-item-product">
						<img src="{{ PUBLIC_ASSETS_URL }}img/img-sidebar-news.jpg" alt="">
						<div class="sale">
							-20%
						</div>
					</div>
					<div class="icon-hot">
						<img src="{{ PUBLIC_ASSETS_URL }}img/icon-hot.png" alt="">
					</div>
					<div class="price">
						<h5><span class="price-sale">3 400 000đ </span><span>/</span><span class="main-price"> Giá:</span> 2.720.000đ</h5>
					</div>
					<div class="title">
						<h3>Lorem ipsum dolor sit amet dolor - 4567</h3>
					</div>
				</a>
			</div>
			<div class="item-product">
				<a href="">
					<div class="img-item-product">
						<img src="{{ PUBLIC_ASSETS_URL }}img/img-sidebar-news.jpg" alt="">
						<div class="sale">
							-20%
						</div>
					</div>
					<div class="icon-hot">
						<img src="{{ PUBLIC_ASSETS_URL }}img/icon-hot.png" alt="">
					</div>
					<div class="price">
						<h5><span class="price-sale">3 400 000đ </span><span>/</span><span class="main-price"> Giá:</span> 2.720.000đ</h5>
					</div>
					<div class="title">
						<h3>Lorem ipsum dolor sit amet dolor - 4567</h3>
					</div>
				</a>
			</div>
			<div class="item-product">
				<a href="">
					<div class="img-item-product">
						<img src="{{ PUBLIC_ASSETS_URL }}img/img-sidebar-news.jpg" alt="">
						<div class="sale">
							-20%
						</div>
					</div>
					<div class="icon-hot">
						<img src="{{ PUBLIC_ASSETS_URL }}img/icon-hot.png" alt="">
					</div>
					<div class="price">
						<h5><span class="price-sale">3 400 000đ </span><span>/</span><span class="main-price"> Giá:</span> 2.720.000đ</h5>
					</div>
					<div class="title">
						<h3>Lorem ipsum dolor sit amet dolor - 4567</h3>
					</div>
				</a>
			</div>
	    </div>
	</div>
</section><!-- #page-header -->
