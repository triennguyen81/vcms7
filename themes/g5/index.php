<?php require_once('php/init.php');?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8"/>
	<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
	<title>G5 - Front-end</title>
	
	<!-- #### CSS #### -->
    <!-- normalize -->
    <link href="css/normalize.css" rel="stylesheet"/>
    <!-- Boostrap -->
    <link href="css/bootstrap.min.css" rel="stylesheet"/>
    <!-- Material font -->
    <link href="css/material-design-iconic-font.min.css" rel="stylesheet"/>
    <!-- Awesome font -->
    <link href="css/font-awesome.min.css" rel="stylesheet"/>
    <!-- Roboto fonts -->
    <!-- Roboto fonts -->
    <link href="css/font-roboto.css" rel="stylesheet"/>
    <!-- Roboto condensed fonts -->
    <link href="css/font-roboto-condensed.css" rel="stylesheet"/>
    <!-- Swiper -->
    <link rel="stylesheet" href="css/owl.carousel.css">
    <link rel="stylesheet" href="css/owl.theme.css">
    <link rel="stylesheet" href="css/owl.transitions.css">


    <link rel="stylesheet" href="js/jquery.mCustomScrollbar.css">

    <!-- Swiper -->
    <link href="js/swiper/swiper.min.css" rel="stylesheet"/>
    <!-- <link href="css/basic.css" rel="stylesheet"/> -->
	<link href="js/m-extend/m-extend.css" rel="stylesheet"/>
	<!-- Slick -->
    <link href="js/slick/slick.css" rel="stylesheet"/>
    <link href="js/slick/slick-theme.css" rel="stylesheet"/>

	<link href="css/slide.css" rel="stylesheet"/>

    <!-- Fotorama -->
    <link rel="stylesheet" type="" href="css/slippry.css">
    <link href="js/fotorama/fotorama.css" rel="stylesheet"/>
    <!-- main -->
    <link href="css/main.css" rel="stylesheet"/>
    <!-- main -->
    <link href="css/reponsive.css" rel="stylesheet"/>
</head>
<body>
<aside id="header">
	<section class="container">
		<div class="header-top">
			<div class="row">
				<div class="col-md-3">
					<section id="logo">
						<a href="?p=home"><img class="img-responsive" src="img/logo.png" alt=""/></a>
					</section><!-- #logo -->
				</div>

				<div class="col-md-9">
					<div class="row">
						<div class="col-md-7">
							<div class="form-search">
								<input type="text" placeholder="Tìm kiếm sản phẩm..." class="form-control-search">
			                    <button type="submit" name="submit"><img src="img/icon-search.png" alt=""></button>
							</div>
						</div>
						<div class="col-md-5">
							<div class="list-icon-shop">
								<ul>
									<li>
										<a href="">
											<img src="img/cart.png" alt="">
											<p>Giỏ hàng</p>
										</a>
									</li>
									<li>
										<a href="">
											<img src="img/gift.png" alt="">
											<p>khuyến mãi</p>
										</a>
									</li>
									<li>
										<a href="">
											<img src="img/order.png" alt="">
											<p>giao hàng</p>
										</a>
									</li>
									<li>
										<a href="">
											<img src="img/cod.png" alt="">
											<p>Cod</p>
										</a>
									</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div><!-- .row-0 -->
		</div>	
	</section>	
</aside><!-- #header -->


	<?php require_once('php/control.php');?>
	<footer id="footer">
		<div class="footer-top">
			<section class="container">
				<div class="row">
					<div class="col-md-8 col-md-offset-2">
						<div class="form-mail">
							<h4>Đăng ký nhận tin khuyến mãi hàng tuần từ G5 Company</h4>
							<div class="form-send-mail">
								<input type="text" placeholder="Địa chỉ email..." class="form-control-search">
			                    <button type="submit" name="submit"><i class="fa fa-paper-plane" aria-hidden="true"></i></button>
							</div>
						</div>
					</div>
				</div>
			</section>
		</div>
		<div class="footer-bot">
			<section class="container">
				<div class="content-top">
					<div class="row">
						<div class="col-md-3">
							<h4>VỀ G5 COMPANY</h4>
							<ul>
								<li><a href="">Tổng quan</a></li>
								<li><a href="">Thẻ thành viên</a></li>
								<li><a href="">Trung tâm bảo hành</a></li>
								<li><a href="">Khách hàng doanh nghiệp</a></li>
							</ul>
						</div>
						<div class="col-md-2">
							<h4>SẢN PHẨM</h4>
							<ul>
								<li><a href="">Thiết bị tin học</a></li>
								<li><a href="">Thiết bị kỹ thuật số</a></li>
								<li><a href="">Phụ kiện</a></li>
							</ul>
						</div>
						<div class="col-md-3">
							<h4>CHÍNH SÁCH & HỖ TRỢ</h4>
							<ul>
								<li><a href="">Hướng dẫn mua hàng</a></li>
								<li><a href="">Hướng dẫn mua trả góp</a></li>
								<li><a href="">Chính sách giao hàng</a></li>
								<li><a href="">Chính sách đổi trả</a></li>
								<li><a href="">Chính sách bảo hành</a></li>
								<li><a href="">Quy chế hoạt động</a></li>
								<li><a href="">Chín sách bảo mật thông tin</a></li>
							</ul>
						</div>
						<div class="col-md-4">
							<h4>LIÊN HỆ</h4>
							<ul>
								<li><img src="img/check.png" alt="">47 Đường Tam Bình, Hiệp Bình Chánh, Thủ Đức, TP.HCM</li>
								<li><img src="img/phone.png" alt="">0909 263 633</li>
								<li><img src="img/mail.png" alt="">lienhe.g5company@gmail.com</li>
							</ul>
						</div>
					</div>
				</div>	
				<img src="img/border-footer.png" alt="">
				<div class="content-footer">
					<div class="row">
						<div class="col-md-10">
							<div class="info-left">
								<p>CÔNG TY TNHH THƯƠNG MẠI G.5</p>
								<p>Số ĐKKD: 0313733397 - Ngày cấp lần đầu 04/04/2016</p>
								<p>Nơi cấp: Phòng đăng ký kinh doanh - Sở kế hoạch và đầu tư TP. Hồ Chí Minh</p>
								<p>Địa chỉ trụ sở: Số 47 Đường Tam Bình, P. Hiệp Bình Chánh, Q. Thủ Đức, TP. Hồ Chí Minh</p>
							</div>
						</div>
						<div class="col-md-2">
							<div class="image-right">
								<img src="img/dk.png" alt="">
							</div>
						</div>
					</div>
				</div>
			</section>
		</div>
	</footer><!-- #footer -->


<!-- #### Import JS File #### -->
<script src="js/jquery-1.11.3.min.js"></script>
<!-- <script src="js/jquery.min.1.7.js"></script> -->
<!-- Boostrap -->
<script src="js/bootstrap.min.js"></script>
<!-- Toolkit boostrap -->
<script src="js/bootstrap-toolkit.min.js"></script>
<script src="js/bootstrap-number-input.js" ></script>
<script src="js/jquery.tabify.js" ></script>
<!-- succinct -->
<!-- <script src="js/jQuery.succinct.min.js"></script> -->
<!-- fix extend -->
<script src="js/m-extend/jquery.mobile-events.min.js"></script>
<script src="js/m-extend/m-extend.js"></script>
<!-- Carousel -->
<script src="js/owl.carousel.min.js"></script>
<!-- Slick -->
<script src="js/slick/slick.min.js"></script>
<script src="js/html5lightbox.js"></script>
<script src="js/slippry.js"></script>
<script src="js/jquery.mCustomScrollbar.concat.min.js"></script>

<!-- main -->
<script src="js/main.js"></script>
<!-- Require js php file ( No delete ) -->
<?php require_once('php/js-file.php');?>
<!-- #### /END Import JS File #### -->
</body>
</html>