{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<section id="wrap-cate">
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <div id="mark"></div>
				<nav id="max-menu-cate" class="expand hidden-xs hidden-sm">
					<button class="title"><i class="fa fa-navicon"></i>Danh mục</button>
					<ul class="lv1">
						<li class="have-child"><a href="?p=product">Sản phẩm khuyến mãi vàng <div class="icon"><img src="{{ PUBLIC_ASSETS_URL }}img/icon/cate-hot.png" alt=""/></div></a></li>
						<li><a href="?p=product">Sản phẩm Combo</a></li>
						<li class="have-child">
							<a href="?p=product">Bao gia ốp lưng <i class="icon fa fa-caret-right"></i></a>
							<ul class="lv2">
								<li class="have-child"><a href="?p=product">Samsung <i class="icon fa fa-caret-right"></i></a>
									<ul class="lv3">
										<li><a href="?p=product">Note 2</a></li>
										<li><a href="?p=product">Note 3</a></li>
										<li><a href="?p=product">Galaxy S5</a></li>
										<li><a href="?p=product">Galaxy S6</a></li>
										<li><a href="?p=product">Galaxy S7</a></li>
										<li><a href="?p=product">Galaxy </a></li>
									</ul>
								</li>
								<li><a href="?p=product">Apple</a></li>
								<li><a href="?p=product">Oppo</a></li>
								<li><a href="?p=product">Lenovo</a></li>
								<li><a href="?p=product">Bphone</a></li>
								<li><a href="?p=product">Xiaomi</a></li>
								<li><a href="?p=product">Asus</a></li>
							</ul><!-- .lv2 -->
						</li>
						<li><a href="?p=product">Sạc dây cáp</a></li>
						<li><a href="?p=product">Miếng dán màn hình</a></li>
						<li><a href="?p=product">Gậy tự sướng</a></li>
						<li><a href="?p=product">Giá đỡ điện thoại</a></li>
						<li><a href="?p=product">Sản phẩm Combo</a></li>
					</ul><!-- .lv1 -->
				</nav><!-- #max-menu-cate -->

				<nav id="nav-menu-cate" class="visible-sm visible-xs" data-toggle="offcanvas" data-target="#min-menu-cate" data-canvas="body">
				    <i class="fa fa-navicon"></i>Danh mục    
				</nav><!-- #nav-menu-page -->

				<nav id="min-menu-cate" class="navmenu navmenu-fixed-left offcanvas">
					<ul class="lv1">
						<li class="have-child active"><a href="?p=product">Sản phẩm khuyến mãi vàng</a></li>
						<li><a href="?p=product">Sản phẩm Combo</a></li>
						<li class="have-child">
							<a href="?p=product">Bao gia ốp lưng <i class="icon fa fa-caret-down"></i></a>
							<ul class="lv2">
								<li class="have-child"><a href="?p=product">Samsung <i class="icon fa fa-caret-down"></i></a>
									<ul class="lv3">
										<li><a href="?p=product">Note 2</a></li>
										<li><a href="?p=product">Note 3</a></li>
										<li><a href="?p=product">Galaxy S5</a></li>
										<li><a href="?p=product">Galaxy S6</a></li>
										<li><a href="?p=product">Galaxy S7</a></li>
										<li><a href="?p=product">Galaxy </a></li>
									</ul>
								</li>
								<li><a href="?p=product">Apple</a></li>
								<li><a href="?p=product">Oppo</a></li>
								<li><a href="?p=product">Lenovo</a></li>
								<li><a href="?p=product">Bphone</a></li>
								<li><a href="?p=product">Xiaomi</a></li>
								<li><a href="?p=product">Asus</a></li>
							</ul><!-- .lv2 -->
						</li>
						<li><a href="?p=product">Sạc dây cáp</a></li>
						<li><a href="?p=product">Miếng dán màn hình</a></li>
						<li><a href="?p=product">Gậy tự sướng</a></li>
						<li><a href="?p=product">Giá đỡ điện thoại</a></li>
						<li><a href="?p=product">Sản phẩm Combo</a></li>
					</ul><!-- .lv1 -->
					<div class="exit" data-toggle="offcanvas" data-target="#min-menu-page" data-canvas="body">
				        Close
				    </div>
				</nav><!-- #max-menu-page -->
            </div>

            <div class="col-md-9">
                <div id="slider">
                    <article style="background-image: url({{ PUBLIC_ASSETS_URL }}img/slider/04.jpg);">   
                        <a class="link" href="#1"></a>
                    </article>
                </div><!-- #slider -->
            </div>
        </div><!-- .row -->
    </div><!-- .container -->
</section><!-- #wrap-cate -->

<main id="home-page">
<section class="h-field">
<div class="container">
	<header>
		<h3 class="title">Sản phẩm khuyến mãi vàng</h3>
	</header>
	<main>
		<div class="row">
			<div class="col-sm-6 col-md-3 wrap-product-item">
				<div class="product-item">
					<a class="img" href="?p=product-detail">
						<img class="img-responsive img-full" src="{{ PUBLIC_ASSETS_URL }}img/product/01.jpg" alt=""/>
						<div class="sale-off">-44%</div>
						<h3 class="title">Curabitur sed lobortis ligula</h3>
					</a><!-- .img -->

					<div class="meta">
						<div class="item pull-left"><i class="fa fa-user"></i> 369</div>
						<div class="item pull-right"><i class="fa fa-clock-o"></i> 675 : 45 : 5</div>
						<div class="clearfix"></div>
					</div><!-- .meta -->

					<div class="info">
						<div class="desc">
							Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque ut erat et dolor gravida eleifend. Etiam varius, odio at porttitor efficitur, justo neque tincidunt neque.
						</div>

						<div class="star">
							<img class="img-responsive" src="{{ PUBLIC_ASSETS_URL }}img/star.png" alt=""/>
						</div>

						<div class="price">
							<div class="old fm-price">180000</div>
							<div class="new fm-price">300000</div>
						</div>
					</div><!-- .info -->
				</div><!-- .product-item -->
			</div><!-- .wrap-product-item -->

			<div class="col-sm-6 col-md-3 wrap-product-item">
				<div class="product-item">
					<a class="img" href="?p=product-detail">
						<img class="img-responsive img-full" src="{{ PUBLIC_ASSETS_URL }}img/product/02.jpg" alt=""/>
						<h3 class="title">Curabitur sed lobortis ligula</h3>
					</a><!-- .img -->

					<div class="meta">
						<div class="item pull-left"><i class="fa fa-user"></i> 230</div>
						<div class="item pull-right"><i class="fa fa-clock-o"></i> 351 : 69 : 5</div>
						<div class="clearfix"></div>
					</div><!-- .meta -->

					<div class="info">
						<div class="desc">
							Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque ut erat et dolor gravida eleifend.
						</div>

						<div class="star">
							<img class="img-responsive" src="{{ PUBLIC_ASSETS_URL }}img/star.png" alt=""/>
						</div>

						<div class="price">
							<div class="new fm-price">250000</div>
						</div>
					</div><!-- .info -->
				</div><!-- .product-item -->
			</div><!-- .wrap-product-item -->

			<div class="clearfix visible-sm"></div>
			<!-- ---- END 2 ---- -->

			<div class="col-sm-6 col-md-3 wrap-product-item">
				<div class="product-item">
					<a class="img" href="?p=product-detail">
						<img class="img-responsive img-full" src="{{ PUBLIC_ASSETS_URL }}img/product/03.jpg" alt=""/>
						<div class="sale-off">-70%</div>
						<h3 class="title">Curabitur sed lobortis ligula</h3>
					</a><!-- .img -->

					<div class="meta">
						<div class="item pull-left"><i class="fa fa-user"></i> 291</div>
						<div class="item pull-right"><i class="fa fa-clock-o"></i> 675 : 45 : 5</div>
						<div class="clearfix"></div>
					</div><!-- .meta -->

					<div class="info">
						<div class="desc">
							Donec luctus tellus in arcu vulputate ultricies. Vivamus elementum tincidunt mi non molestie.
						</div>

						<div class="star">
							<img class="img-responsive" src="{{ PUBLIC_ASSETS_URL }}img/star.png" alt=""/>
						</div>

						<div class="price">
							<div class="old fm-price">290000</div>
							<div class="new fm-price">30000</div>
						</div>
					</div><!-- .info -->
				</div><!-- .product-item -->
			</div><!-- .wrap-product-item -->

			<div class="col-sm-6 col-md-3 wrap-product-item">
				<div class="product-item">
					<a class="img" href="?p=product-detail">
						<img class="img-responsive img-full" src="{{ PUBLIC_ASSETS_URL }}img/product/04.jpg" alt=""/>
						<h3 class="title">Nullam non pharetra lacus</h3>
					</a><!-- .img -->

					<div class="meta">
						<div class="item pull-left"><i class="fa fa-user"></i> 230</div>
						<div class="item pull-right"><i class="fa fa-clock-o"></i> 351 : 69 : 5</div>
						<div class="clearfix"></div>
					</div><!-- .meta -->

					<div class="info">
						<div class="desc">
							Lorem ipsum dolor sit amet
						</div>

						<div class="star">
							<img class="img-responsive" src="{{ PUBLIC_ASSETS_URL }}img/star.png" alt=""/>
						</div>

						<div class="price">
							<div class="new fm-price">120000</div>
						</div>
					</div><!-- .info -->
				</div><!-- .product-item -->
			</div><!-- .wrap-product-item -->

			<div class="clearfix visible-sm"></div>
			<div class="clearfix visible-md visible-lg"></div>
			<!-- ---- END 4 ---- -->

			<div class="col-sm-6 col-md-3 wrap-product-item">
				<div class="product-item">
					<a class="img" href="?p=product-detail">
						<img class="img-responsive img-full" src="{{ PUBLIC_ASSETS_URL }}img/product/05.jpg" alt=""/>
						<div class="sale-off">-44%</div>
						<h3 class="title">Donec ut dignissim massa</h3>
					</a><!-- .img -->

					<div class="meta">
						<div class="item pull-left"><i class="fa fa-user"></i> 369</div>
						<div class="item pull-right"><i class="fa fa-clock-o"></i> 675 : 45 : 5</div>
						<div class="clearfix"></div>
					</div><!-- .meta -->

					<div class="info">
						<div class="desc">
							Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque ut erat et dolor gravida eleifend. Etiam varius, odio at porttitor efficitur, justo neque tincidunt neque.
						</div>

						<div class="star">
							<img class="img-responsive" src="{{ PUBLIC_ASSETS_URL }}img/star.png" alt=""/>
						</div>

						<div class="price">
							<div class="old fm-price">180000</div>
							<div class="new fm-price">300000</div>
						</div>
					</div><!-- .info -->
				</div><!-- .product-item -->
			</div><!-- .wrap-product-item -->

			<div class="col-sm-6 col-md-3 wrap-product-item">
				<div class="product-item">
					<a class="img" href="?p=product-detail">
						<img class="img-responsive img-full" src="{{ PUBLIC_ASSETS_URL }}img/product/06.jpg" alt=""/>
						<h3 class="title">Proin ullamcorper metus</h3>
					</a><!-- .img -->

					<div class="meta">
						<div class="item pull-left"><i class="fa fa-user"></i> 230</div>
						<div class="item pull-right"><i class="fa fa-clock-o"></i> 351 : 69 : 5</div>
						<div class="clearfix"></div>
					</div><!-- .meta -->

					<div class="info">
						<div class="desc">
							Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque ut erat et dolor gravida eleifend.
						</div>

						<div class="star">
							<img class="img-responsive" src="{{ PUBLIC_ASSETS_URL }}img/star.png" alt=""/>
						</div>

						<div class="price">
							<div class="new fm-price">250000</div>
						</div>
					</div><!-- .info -->
				</div><!-- .product-item -->
			</div><!-- .wrap-product-item -->

			<div class="clearfix visible-sm"></div>
			<!-- ---- END 2 ---- -->

			<div class="col-sm-6 col-md-3 wrap-product-item">
				<div class="product-item">
					<a class="img" href="?p=product-detail">
						<img class="img-responsive img-full" src="{{ PUBLIC_ASSETS_URL }}img/product/07.jpg" alt=""/>
						<div class="sale-off">-70%</div>
						<h3 class="title">Curabitur sed lobortis ligula</h3>
					</a><!-- .img -->

					<div class="meta">
						<div class="item pull-left"><i class="fa fa-user"></i> 291</div>
						<div class="item pull-right"><i class="fa fa-clock-o"></i> 675 : 45 : 5</div>
						<div class="clearfix"></div>
					</div><!-- .meta -->

					<div class="info">
						<div class="desc">
							Donec luctus tellus in arcu vulputate ultricies. Vivamus elementum tincidunt mi non molestie.
						</div>

						<div class="star">
							<img class="img-responsive" src="{{ PUBLIC_ASSETS_URL }}img/star.png" alt=""/>
						</div>

						<div class="price">
							<div class="old fm-price">290000</div>
							<div class="new fm-price">30000</div>
						</div>
					</div><!-- .info -->
				</div><!-- .product-item -->
			</div><!-- .wrap-product-item -->

			<div class="col-sm-6 col-md-3 wrap-product-item">
				<div class="product-item">
					<a class="img" href="?p=product-detail">
						<img class="img-responsive img-full" src="{{ PUBLIC_ASSETS_URL }}img/product/08.jpg" alt=""/>
						<h3 class="title">Curabitur sed lobortis ligula</h3>
					</a><!-- .img -->

					<div class="meta">
						<div class="item pull-left"><i class="fa fa-user"></i> 230</div>
						<div class="item pull-right"><i class="fa fa-clock-o"></i> 351 : 69 : 5</div>
						<div class="clearfix"></div>
					</div><!-- .meta -->

					<div class="info">
						<div class="desc">
							Lorem ipsum dolor sit amet
						</div>

						<div class="star">
							<img class="img-responsive" src="{{ PUBLIC_ASSETS_URL }}img/star.png" alt=""/>
						</div>

						<div class="price">
							<div class="new fm-price">120000</div>
						</div>
					</div><!-- .info -->
				</div><!-- .product-item -->
			</div><!-- .wrap-product-item -->

			<div class="clearfix visible-sm"></div>
			<div class="clearfix visible-md visible-lg"></div>
			<!-- ---- END 4 ---- -->
			</div><!-- .row -->
		<div class="more">
			<a href="?p=product">Xem tất cả</a>
		</div>
	</main>
</div><!-- .container -->
</section><!-- .h-field -->

</main><!-- #home-page -->
{% endblock %}
{% block custom_js %}
<script src="{{ PUBLIC_ASSETS_URL }}js/home.js"></script>
{% endblock custom_js %}