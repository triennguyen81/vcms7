{% extends 'layout.tpl' %}

{% block custom_css %}
<style type="text/css">

</style>
{% endblock custom_css %}

{% block breadcrumb %}
{% endblock breadcrumb %}

{% block body %}
<section id="main-home">
	<div class="main-content-home">
		<section class="container">
			<div class="main-home-top">
				<div class="row">
					<div class="col-md-3">
						<section class="detail-page sidebar-top">
							<div class="title">
								<h4>DANH MỤC SẢN PHẨM</h4>
							</div>
							<div class="content-sidebar-top">
								{% include 'partials/product_category.tpl' %}
							</div>
						</section><!-- #detail-page -->
					</div>
					<div class="col-md-9">
						<ul id="thumbnails">
							<li>
							    <a href="#slide1">
							      <img src="{{ PUBLIC_ASSETS_URL }}img/img-slider.png" alt="">
							    </a>
							</li>
							<li>
							    <a href="#slide2">
							      <img src="{{ PUBLIC_ASSETS_URL }}img/img-slider1.png" alt="">
							    </a>
							</li>
							<li>
							    <a href="#slide3">
							      <img src="{{ PUBLIC_ASSETS_URL }}img/img-slider.png" alt="">
							    </a>
							</li>
							<li>
							    <a href="#slide4">
							      <img src="{{ PUBLIC_ASSETS_URL }}img/img-slider1.png" alt="">
							    </a>
							</li>
							<li>
							    <a href="#slide5">
							      <img src="{{ PUBLIC_ASSETS_URL }}img/img-slider1.png" alt="">
							    </a>
							</li>
						</ul>
						<div class="thumb-box">
							<!-- <div class="row"> -->
							  	<ul class="thumbs">
								    <li><a href="#1" data-slide="1">
								    	<div class="content">
								    		<p>Khuyến mãi <br>mừng khai trương</p>
								    	</div>
								    </a></li>
								    <li><a href="#2" data-slide="2">
								    	<div class="content">
								    		<p>Khuyến mãi <br>chuôt không dây</p>
								    	</div>
								    </a></li>
								    <li><a href="#3" data-slide="3">
								    	<div class="content">
								    		<p>Khuyến mãi <br>duy nhất 05 ngày</p>
								    	</div>
								    </a></li>
								    <li><a href="#4" data-slide="4">
								    	<div class="content">
								    		<p>Khuyến mãi <br>không người lái</p>
								    	</div>
								    </a></li>
								    <li><a href="#5" data-slide="5">
								    	<div class="content">
								    		<p>Khuyến mãi <br>Khuyến mãi lớn</p>
								    	</div>
								    </a></li>
							  	</ul>
							<!-- </div> -->
						</div>
					</div>
				</div>
			</div>
			<div class="main-product">
				<div class="row">
					<div class="col-md-9">
						<div class="detail-main-product">
							<ul id="menu-main-product">
							    <li class="active"><a href="#productnews"><img src="{{ PUBLIC_ASSETS_URL }}img/icon-pro-news.png" alt="">SẢN PHẨM MỚI</a></li>
							    <li><a href="#productsell"><img src="{{ PUBLIC_ASSETS_URL }}img/icon-selling.png" alt="">Sản phẩm bán chạy</a></li>
							    <div class="view-all"><a href="">Xem chi tiết <i class="fa fa-angle-double-right" aria-hidden="true"></i></a></div>
							</ul>

							<div id="productnews">
							   <div class="row">
							   		<div class="col-md-3">
							   			<div class="item-product-news">
								   			<a href="">
								   				<div class="image">
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-product.png" alt="">
								   					<div class="icon-news">
								   						<p>New</p>
								   					</div>
								   				</div>
								   				<div class="content-product">
								   					<h5>Samsung Galaxy S7 edge 32GB</h5>
								   					<h2>18,490,000đ</h2>
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   					<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt="">Giảm: 200,000đ</p>
								   				</div>
								   			</a>
							   			</div>
							   		</div>
							   		<div class="col-md-3">
							   			<div class="item-product-news">
								   			<a href="">
								   				<div class="image">
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-product.png" alt="">
								   					<div class="icon-news">
								   						<p>New</p>
								   					</div>
								   				</div>
								   				<div class="content-product">
								   					<h5>Samsung Galaxy S7 edge 32GB</h5>
								   					<h2>18,490,000đ</h2>
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   					<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt="">Giảm: 200,000đ</p>
								   				</div>
								   			</a>
							   			</div>
							   		</div>
							   		<div class="col-md-3">
							   			<div class="item-product-news">
								   			<a href="">
								   				<div class="image">
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-product.png" alt="">
								   					<div class="icon-news">
								   						<p>New</p>
								   					</div>
								   				</div>
								   				<div class="content-product">
								   					<h5>Samsung Galaxy S7 edge 32GB</h5>
								   					<h2>18,490,000đ</h2>
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   					<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt="">Giảm: 200,000đ</p>
								   				</div>
								   			</a>
							   			</div>
							   		</div>
							   		<div class="col-md-3">
							   			<div class="item-product-news">
								   			<a href="">
								   				<div class="image">
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-product.png" alt="">
								   					<div class="icon-news">
								   						<p>New</p>
								   					</div>
								   				</div>
								   				<div class="content-product">
								   					<h5>Samsung Galaxy S7 edge 32GB</h5>
								   					<h2>18,490,000đ</h2>
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   					<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt="">Giảm: 200,000đ</p>
								   				</div>
								   			</a>
							   			</div>
							   		</div>
							   		<div class="col-md-3">
							   			<div class="item-product-news">
								   			<a href="">
								   				<div class="image">
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-product.png" alt="">
								   					<div class="icon-news">
								   						<p>New</p>
								   					</div>
								   				</div>
								   				<div class="content-product">
								   					<h5>Samsung Galaxy S7 edge 32GB</h5>
								   					<h2>18,490,000đ</h2>
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   					<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt="">Giảm: 200,000đ</p>
								   				</div>
								   			</a>
							   			</div>
							   		</div>
							   		<div class="col-md-3">
							   			<div class="item-product-news">
								   			<a href="">
								   				<div class="image">
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-product.png" alt="">
								   					<div class="icon-news">
								   						<p>New</p>
								   					</div>
								   				</div>
								   				<div class="content-product">
								   					<h5>Samsung Galaxy S7 edge 32GB</h5>
								   					<h2>18,490,000đ</h2>
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   					<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt="">Giảm: 200,000đ</p>
								   				</div>
								   			</a>
							   			</div>
							   		</div>
							   		<div class="col-md-3">
							   			<div class="item-product-news">
								   			<a href="">
								   				<div class="image">
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-product.png" alt="">
								   					<div class="icon-news">
								   						<p>New</p>
								   					</div>
								   				</div>
								   				<div class="content-product">
								   					<h5>Samsung Galaxy S7 edge 32GB</h5>
								   					<h2>18,490,000đ</h2>
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   					<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt="">Giảm: 200,000đ</p>
								   				</div>
								   			</a>
							   			</div>
							   		</div>
							   		<div class="col-md-3">
							   			<div class="item-product-news">
								   			<a href="">
								   				<div class="image">
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-product.png" alt="">
								   					<div class="icon-news">
								   						<p>New</p>
								   					</div>
								   				</div>
								   				<div class="content-product">
								   					<h5>Samsung Galaxy S7 edge 32GB</h5>
								   					<h2>18,490,000đ</h2>
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   					<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt="">Giảm: 200,000đ</p>
								   				</div>
								   			</a>
							   			</div>
							   		</div>
							   </div>
							</div>
							<div id="productsell">
							   <div class="row">
							   		<div class="col-md-3">
							   			<div class="item-product-news">
								   			<a href="">
								   				<div class="image">
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-product.png" alt="">
								   					<div class="icon-news">
								   						<p>New</p>
								   					</div>
								   				</div>
								   				<div class="content-product">
								   					<h5>Samsung Galaxy S7 edge 32GB</h5>
								   					<h2>18,490,000đ</h2>
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   					<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt="">Giảm: 200,000đ</p>
								   				</div>
								   			</a>
							   			</div>
							   		</div>
							   		<div class="col-md-3">
							   			<div class="item-product-news">
								   			<a href="">
								   				<div class="image">
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-product.png" alt="">
								   					<div class="icon-news">
								   						<p>New</p>
								   					</div>
								   				</div>
								   				<div class="content-product">
								   					<h5>Samsung Galaxy S7 edge 32GB</h5>
								   					<h2>18,490,000đ</h2>
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   					<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt="">Giảm: 200,000đ</p>
								   				</div>
								   			</a>
							   			</div>
							   		</div>
							   		<div class="col-md-3">
							   			<div class="item-product-news">
								   			<a href="">
								   				<div class="image">
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-product.png" alt="">
								   					<div class="icon-news">
								   						<p>New</p>
								   					</div>
								   				</div>
								   				<div class="content-product">
								   					<h5>Samsung Galaxy S7 edge 32GB</h5>
								   					<h2>18,490,000đ</h2>
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   					<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt="">Giảm: 200,000đ</p>
								   				</div>
								   			</a>
							   			</div>
							   		</div>
							   		<div class="col-md-3">
							   			<div class="item-product-news">
								   			<a href="">
								   				<div class="image">
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-product.png" alt="">
								   					<div class="icon-news">
								   						<p>New</p>
								   					</div>
								   				</div>
								   				<div class="content-product">
								   					<h5>Samsung Galaxy S7 edge 32GB</h5>
								   					<h2>18,490,000đ</h2>
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   					<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt="">Giảm: 200,000đ</p>
								   				</div>
								   			</a>
							   			</div>
							   		</div>
							   		<div class="col-md-3">
							   			<div class="item-product-news">
								   			<a href="">
								   				<div class="image">
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-product.png" alt="">
								   					<div class="icon-news">
								   						<p>New</p>
								   					</div>
								   				</div>
								   				<div class="content-product">
								   					<h5>Samsung Galaxy S7 edge 32GB</h5>
								   					<h2>18,490,000đ</h2>
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   					<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt="">Giảm: 200,000đ</p>
								   				</div>
								   			</a>
							   			</div>
							   		</div>
							   		<div class="col-md-3">
							   			<div class="item-product-news">
								   			<a href="">
								   				<div class="image">
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-product.png" alt="">
								   					<div class="icon-news">
								   						<p>New</p>
								   					</div>
								   				</div>
								   				<div class="content-product">
								   					<h5>Samsung Galaxy S7 edge 32GB</h5>
								   					<h2>18,490,000đ</h2>
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   					<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt="">Giảm: 200,000đ</p>
								   				</div>
								   			</a>
							   			</div>
							   		</div>
							   		<div class="col-md-3">
							   			<div class="item-product-news">
								   			<a href="">
								   				<div class="image">
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-product.png" alt="">
								   					<div class="icon-news">
								   						<p>New</p>
								   					</div>
								   				</div>
								   				<div class="content-product">
								   					<h5>Samsung Galaxy S7 edge 32GB</h5>
								   					<h2>18,490,000đ</h2>
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   					<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt="">Giảm: 200,000đ</p>
								   				</div>
								   			</a>
							   			</div>
							   		</div>
							   </div>
							</div>
						</div>
					</div>
					<div class="col-md-3">
						{% include 'Frontpage/sidebar_right.tpl' %}
					</div>
				</div>
			</div>
			<div class="list-detail-product">
				<div class="title">
					<h4>THIẾT BỊ TIN HỌC</h4>
					<div class="select-product">
						<ul>
							<li><a href="">USB</a></li>
							<li>/</li>
							<li><a href="">Mouse</a></li>
							<li>/</li>
							<li><a href="">Headphone</a></li>
						</ul>
					</div>
				</div>
				<div class="detail-product">
					<div class="row">
						<div class="col-md-3">
							<div class="item-left">
								<img src="{{ PUBLIC_ASSETS_URL }}img/banner-pro-left.png" alt="">
							</div>
						</div>
						<div class="col-md-9">
							<div class="row">
							<div class="owl-carousel owl-theme list-product" id="owl-list-product">
								<div class="col-md-3">
									<div class="item-detail-product">
										<a href="">
											<div class="image">
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-product-sale.png" alt="">
												<div class="saleoff">
													<img src="{{ PUBLIC_ASSETS_URL }}img/sale-off.png" alt="">
												</div>
											</div>
											<div class="content">
												<h5>Điện thoại Wiko</h5>
												<h3>2,990,000đ</h3>
												<h4>2,990,000đ</h4>
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   				<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt=""><span>Mua online giảm:</span> 200,000đ</p>
											</div>
										</a>
									</div>
								</div>
								<div class="col-md-3">
									<div class="item-detail-product">
										<a href="">
											<div class="image">
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-product-sale.png" alt="">
												<div class="saleoff">
													<img src="{{ PUBLIC_ASSETS_URL }}img/sale-off.png" alt="">
												</div>
											</div>
											<div class="content">
												<h5>Điện thoại Wiko</h5>
												<h3>2,990,000đ</h3>
												<h4>2,990,000đ</h4>
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   				<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt=""><span>Mua online giảm:</span> 200,000đ</p>
											</div>
										</a>
									</div>
								</div>
								<div class="col-md-3">
									<div class="item-detail-product">
										<a href="">
											<div class="image">
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-product-sale.png" alt="">
												<div class="saleoff">
													<img src="{{ PUBLIC_ASSETS_URL }}img/sale-off.png" alt="">
												</div>
											</div>
											<div class="content">
												<h5>Điện thoại Wiko</h5>
												<h3>2,990,000đ</h3>
												<h4>2,990,000đ</h4>
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   				<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt=""><span>Mua online giảm:</span> 200,000đ</p>
											</div>
										</a>
									</div>
								</div>
								<div class="col-md-3">
									<div class="item-detail-product">
										<a href="">
											<div class="image">
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-product-sale.png" alt="">
												<div class="saleoff">
													<img src="{{ PUBLIC_ASSETS_URL }}img/sale-off.png" alt="">
												</div>
											</div>
											<div class="content">
												<h5>Điện thoại Wiko</h5>
												<h3>2,990,000đ</h3>
												<h4>2,990,000đ</h4>
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   				<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt=""><span>Mua online giảm:</span> 200,000đ</p>
											</div>
										</a>
									</div>
								</div>
								<div class="col-md-3">
									<div class="item-detail-product">
										<a href="">
											<div class="image">
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-product-sale.png" alt="">
												<div class="saleoff">
													<img src="{{ PUBLIC_ASSETS_URL }}img/sale-off.png" alt="">
												</div>
											</div>
											<div class="content">
												<h5>Điện thoại Wiko</h5>
												<h3>2,990,000đ</h3>
												<h4>2,990,000đ</h4>
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   				<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt=""><span>Mua online giảm:</span> 200,000đ</p>
											</div>
										</a>
									</div>
								</div>
							</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="list-detail-product">
				<div class="title">
					<h4>THIẾT BỊ KĨ THUẬT SỐ</h4>
					<div class="select-product">
						<ul>
							<li><a href="">USB</a></li>
							<li>/</li>
							<li><a href="">Mouse</a></li>
							<li>/</li>
							<li><a href="">Headphone</a></li>
						</ul>
					</div>
				</div>
				<div class="detail-product">
					<div class="row">
						<div class="col-md-3">
							<div class="item-left">
								<img src="{{ PUBLIC_ASSETS_URL }}img/banner-pro-left.png" alt="">
							</div>
						</div>
						<div class="col-md-9">
							<div class="row">
							<div class="owl-carousel owl-theme list-product" id="owl-list-product">
								<div class="col-md-3">
									<div class="item-detail-product">
										<a href="">
											<div class="image">
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-product-sale.png" alt="">
												<div class="saleoff">
													<img src="{{ PUBLIC_ASSETS_URL }}img/sale-off.png" alt="">
												</div>
											</div>
											<div class="content">
												<h5>Điện thoại Wiko</h5>
												<h3>2,990,000đ</h3>
												<h4>2,990,000đ</h4>
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   				<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt=""><span>Mua online giảm:</span> 200,000đ</p>
											</div>
										</a>
									</div>
								</div>
								<div class="col-md-3">
									<div class="item-detail-product">
										<a href="">
											<div class="image">
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-product-sale.png" alt="">
												<div class="saleoff">
													<img src="{{ PUBLIC_ASSETS_URL }}img/sale-off.png" alt="">
												</div>
											</div>
											<div class="content">
												<h5>Điện thoại Wiko</h5>
												<h3>2,990,000đ</h3>
												<h4>2,990,000đ</h4>
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   				<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt=""><span>Mua online giảm:</span> 200,000đ</p>
											</div>
										</a>
									</div>
								</div>
								<div class="col-md-3">
									<div class="item-detail-product">
										<a href="">
											<div class="image">
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-product-sale.png" alt="">
												<div class="saleoff">
													<img src="{{ PUBLIC_ASSETS_URL }}img/sale-off.png" alt="">
												</div>
											</div>
											<div class="content">
												<h5>Điện thoại Wiko</h5>
												<h3>2,990,000đ</h3>
												<h4>2,990,000đ</h4>
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   				<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt=""><span>Mua online giảm:</span> 200,000đ</p>
											</div>
										</a>
									</div>
								</div>
								<div class="col-md-3">
									<div class="item-detail-product">
										<a href="">
											<div class="image">
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-product-sale.png" alt="">
												<div class="saleoff">
													<img src="{{ PUBLIC_ASSETS_URL }}img/sale-off.png" alt="">
												</div>
											</div>
											<div class="content">
												<h5>Điện thoại Wiko</h5>
												<h3>2,990,000đ</h3>
												<h4>2,990,000đ</h4>
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   				<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt=""><span>Mua online giảm:</span> 200,000đ</p>
											</div>
										</a>
									</div>
								</div>
								<div class="col-md-3">
									<div class="item-detail-product">
										<a href="">
											<div class="image">
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-product-sale.png" alt="">
												<div class="saleoff">
													<img src="{{ PUBLIC_ASSETS_URL }}img/sale-off.png" alt="">
												</div>
											</div>
											<div class="content">
												<h5>Điện thoại Wiko</h5>
												<h3>2,990,000đ</h3>
												<h4>2,990,000đ</h4>
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   				<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt=""><span>Mua online giảm:</span> 200,000đ</p>
											</div>
										</a>
									</div>
								</div>
							</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="list-detail-product">
				<div class="title">
					<h4>THIẾT BỊ TIN HỌC</h4>
					<div class="select-product">
						<ul>
							<li><a href="">USB</a></li>
							<li>/</li>
							<li><a href="">Mouse</a></li>
							<li>/</li>
							<li><a href="">Headphone</a></li>
						</ul>
					</div>
				</div>
				<div class="detail-product">
					<div class="row">
						<div class="col-md-3">
							<div class="item-left">
								<img src="{{ PUBLIC_ASSETS_URL }}img/banner-pro-left.png" alt="">
							</div>
						</div>
						<div class="col-md-9">
							<div class="row">
							<div class="owl-carousel owl-theme list-product" id="owl-list-product">
								<div class="col-md-3">
									<div class="item-detail-product">
										<a href="">
											<div class="image">
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-product-sale.png" alt="">
												<div class="saleoff">
													<img src="{{ PUBLIC_ASSETS_URL }}img/sale-off.png" alt="">
												</div>
											</div>
											<div class="content">
												<h5>Điện thoại Wiko</h5>
												<h3>2,990,000đ</h3>
												<h4>2,990,000đ</h4>
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   				<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt=""><span>Mua online giảm:</span> 200,000đ</p>
											</div>
										</a>
									</div>
								</div>
								<div class="col-md-3">
									<div class="item-detail-product">
										<a href="">
											<div class="image">
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-product-sale.png" alt="">
												<div class="saleoff">
													<img src="{{ PUBLIC_ASSETS_URL }}img/sale-off.png" alt="">
												</div>
											</div>
											<div class="content">
												<h5>Điện thoại Wiko</h5>
												<h3>2,990,000đ</h3>
												<h4>2,990,000đ</h4>
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   				<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt=""><span>Mua online giảm:</span> 200,000đ</p>
											</div>
										</a>
									</div>
								</div>
								<div class="col-md-3">
									<div class="item-detail-product">
										<a href="">
											<div class="image">
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-product-sale.png" alt="">
												<div class="saleoff">
													<img src="{{ PUBLIC_ASSETS_URL }}img/sale-off.png" alt="">
												</div>
											</div>
											<div class="content">
												<h5>Điện thoại Wiko</h5>
												<h3>2,990,000đ</h3>
												<h4>2,990,000đ</h4>
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   				<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt=""><span>Mua online giảm:</span> 200,000đ</p>
											</div>
										</a>
									</div>
								</div>
								<div class="col-md-3">
									<div class="item-detail-product">
										<a href="">
											<div class="image">
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-product-sale.png" alt="">
												<div class="saleoff">
													<img src="{{ PUBLIC_ASSETS_URL }}img/sale-off.png" alt="">
												</div>
											</div>
											<div class="content">
												<h5>Điện thoại Wiko</h5>
												<h3>2,990,000đ</h3>
												<h4>2,990,000đ</h4>
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   				<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt=""><span>Mua online giảm:</span> 200,000đ</p>
											</div>
										</a>
									</div>
								</div>
								<div class="col-md-3">
									<div class="item-detail-product">
										<a href="">
											<div class="image">
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-product-sale.png" alt="">
												<div class="saleoff">
													<img src="{{ PUBLIC_ASSETS_URL }}img/sale-off.png" alt="">
												</div>
											</div>
											<div class="content">
												<h5>Điện thoại Wiko</h5>
												<h3>2,990,000đ</h3>
												<h4>2,990,000đ</h4>
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   				<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt=""><span>Mua online giảm:</span> 200,000đ</p>
											</div>
										</a>
									</div>
								</div>
							</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="list-detail-product">
				<div class="title">
					<h4>THIẾT BỊ KĨ THUẬT SỐ</h4>
					<div class="select-product">
						<ul>
							<li><a href="">USB</a></li>
							<li>/</li>
							<li><a href="">Mouse</a></li>
							<li>/</li>
							<li><a href="">Headphone</a></li>
						</ul>
					</div>
				</div>
				<div class="detail-product">
					<div class="row">
						<div class="col-md-3">
							<div class="item-left">
								<img src="{{ PUBLIC_ASSETS_URL }}img/banner-pro-left.png" alt="">
							</div>
						</div>
						<div class="col-md-9">
							<div class="row">
							<div class="owl-carousel owl-theme list-product" id="owl-list-product">
								<div class="col-md-3">
									<div class="item-detail-product">
										<a href="">
											<div class="image">
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-product-sale.png" alt="">
												<div class="saleoff">
													<img src="{{ PUBLIC_ASSETS_URL }}img/sale-off.png" alt="">
												</div>
											</div>
											<div class="content">
												<h5>Điện thoại Wiko</h5>
												<h3>2,990,000đ</h3>
												<h4>2,990,000đ</h4>
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   				<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt=""><span>Mua online giảm:</span> 200,000đ</p>
											</div>
										</a>
									</div>
								</div>
								<div class="col-md-3">
									<div class="item-detail-product">
										<a href="">
											<div class="image">
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-product-sale.png" alt="">
												<div class="saleoff">
													<img src="{{ PUBLIC_ASSETS_URL }}img/sale-off.png" alt="">
												</div>
											</div>
											<div class="content">
												<h5>Điện thoại Wiko</h5>
												<h3>2,990,000đ</h3>
												<h4>2,990,000đ</h4>
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   				<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt=""><span>Mua online giảm:</span> 200,000đ</p>
											</div>
										</a>
									</div>
								</div>
								<div class="col-md-3">
									<div class="item-detail-product">
										<a href="">
											<div class="image">
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-product-sale.png" alt="">
												<div class="saleoff">
													<img src="{{ PUBLIC_ASSETS_URL }}img/sale-off.png" alt="">
												</div>
											</div>
											<div class="content">
												<h5>Điện thoại Wiko</h5>
												<h3>2,990,000đ</h3>
												<h4>2,990,000đ</h4>
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   				<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt=""><span>Mua online giảm:</span> 200,000đ</p>
											</div>
										</a>
									</div>
								</div>
								<div class="col-md-3">
									<div class="item-detail-product">
										<a href="">
											<div class="image">
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-product-sale.png" alt="">
												<div class="saleoff">
													<img src="{{ PUBLIC_ASSETS_URL }}img/sale-off.png" alt="">
												</div>
											</div>
											<div class="content">
												<h5>Điện thoại Wiko</h5>
												<h3>2,990,000đ</h3>
												<h4>2,990,000đ</h4>
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   				<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt=""><span>Mua online giảm:</span> 200,000đ</p>
											</div>
										</a>
									</div>
								</div>
								<div class="col-md-3">
									<div class="item-detail-product">
										<a href="">
											<div class="image">
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-product-sale.png" alt="">
												<div class="saleoff">
													<img src="{{ PUBLIC_ASSETS_URL }}img/sale-off.png" alt="">
												</div>
											</div>
											<div class="content">
												<h5>Điện thoại Wiko</h5>
												<h3>2,990,000đ</h3>
												<h4>2,990,000đ</h4>
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   				<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt=""><span>Mua online giảm:</span> 200,000đ</p>
											</div>
										</a>
									</div>
								</div>
							</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
	</div>
</section><!-- #page-header -->

{% endblock body %}

{% block custom_js %}
<script type="text/javascript">
jQuery(document).ready(function($){

});
</script>
{% endblock custom_js %}