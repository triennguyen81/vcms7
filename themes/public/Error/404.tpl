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
		<div id="path-panel" class="box box-default">
			<div class="box-header with-border">
				<i class="fa fa-warning"></i><h3 class="box-title">Dành cho quản trị viên</h3>
			</div>
			<div class="box-body">
				<div class="alert alert-info alert-dismissible">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
					<h4><i class="fa fa-info"></i> Lưu ý!</h4>
					<ul><li>Bạn nhìn thấy nội dung này vì bạn hiện đang là quản trị viên website <a href="{{ BASE_URL }}">{{ BASE_URL }}</a>.</li>
					<li>Trang mà bạn đang xem hiện đang bị lỗi 404. Khả năng do nội dung trang này không được kích hoạt hoặc đã bị xoá khỏi hệ thống.</li>
					<li>Bạn có thể sử dụng chức năng chuyển hướng đường dẫn dưới đây để chuyển trang này đến nội dung tương thích cho người dùng.</li></ul>
				</div>
				<div class="form-group">
					<form action="{{ BASE_URL }}vsadmin.php?vs=path" method="post" />
					<input name="real" type="hidden" value="{{ REQUEST.get('vs') }}" />
					<label>Chuyển đường dẫn này đến</label>
					<div class="input-group">
						<input name="alias" type="text" class="form-control" />
						<span class="input-group-btn"><button class="btn btn-info">Chuyển</button></span>
					</div>
					</form>
				</div>
			</div>
		</div>
		{% endif %}
	</div>
</body>
</html>
