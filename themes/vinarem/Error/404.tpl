<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
	<title>Không tìm thấy trang yêu cầu - Lỗi 404</title>
	<meta name="viewport" content="width=device-width">
	<link href='http://fonts.googleapis.com/css?family=Amarante' rel='stylesheet' type='text/css'>
	<style type="text/css">
		body{
			background:url("{{ PUBLIC_ASSETS_URL ~ 'img/404/bg.png' }}");
			margin:0;
		}
		.wrap{
			margin:0 auto;
			width:1000px;
		}
		.logo{
			text-align:center;
		}
		.logo p span{
			color:lightgreen;
		}
		.sub a{
			color:white;
			background:rgba(0,0,0,0.3);
			text-decoration:none;
			padding:5px 10px;
			font-size:13px;
			font-family: arial, serif;
			font-weight:bold;
		}
		.footer{
			color:#555;
			position:absolute;
			right:10px;
			bottom:10px;
			font-weight:bold;
			font-family:arial, serif;
		}
		.footer a{
			font-size:16px;
			color:#ff4800;
		}
	</style>
</head>
<body>
	<img src="{{ PUBLIC_ASSETS_URL ~ 'img/404/label.png' }}"/>
	<div class="wrap">
		<div class="logo">
			<img src="{{ PUBLIC_ASSETS_URL ~ 'img/404/woody-404.png' }}"/>
			<div class="sub">
				<p><a href="{{ BASE_URL }}" title="Quay về trang chủ">Quay về trang chủ</a></p>
			</div>
		</div><!-- .logo -->
	</div><!-- .wrap -->
</body>
</html>
