<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
	<title>Không tìm thấy trang yêu cầu - Lỗi 404</title>
	<meta name="viewport" content="width=device-width">
	<link href='http://fonts.googleapis.com/css?family=Amarante' rel='stylesheet' type='text/css'>
	<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/dist/css/AdminLTE.min.css">
	<style type="text/css">
		body{
			background:url("{{ GLOBAL_ASSETS_URL }}img/404/bg.png");
			margin:0;
		}
		body>img { position: absolute; top: 0; }
		.wrap {
			background-color: rgba(255, 255, 255, 0.6);
			width: 600px;
			margin: 50px auto 0 auto;
			padding: 20px;
			border-radius: 10px;
			border: 1px solid #ddd;
			font-size: 20px;
			line-height: 1.3em;
			text-align: center;
		}
	li { text-align: left; }
	</style>
</head>
<body>
	<img src="{{ GLOBAL_ASSETS_URL }}img/404/label.png"/>
    <div class="wrap">
	{% if ADMIN.getId is empty %}
		<div class="logo">
			<img src="{{ GLOBAL_ASSETS_URL }}img/404/woody-404.png"/>
			<div class="sub">
				<p><a href="{{ BASE_URL }}" title="Quay về trang chủ">Quay về trang chủ</a></p>
			</div>
		</div><!-- .logo -->
	{% else %}
		{% include 'Error/admin.tpl' %}
	{% endif %}
	</div>
</body>
</html>
