<div class="menu-breadcrumb">
			<ul class="list breadcrumb">
				<div class="back">
					<a href="javascript:history.go(-1);"><i class="fa fa-angle-double-left"></i> Quay lại</a>
				</div>
				<li><a href=""><i class="fa fa-home"></i></a></li>
				{% for nav in BREADCRUMB %}
				<li><a href="{{ BASE_URL }}{{ nav.path }}">{{ nav.title }}</a></li>
				{% endfor %}
			</ul>
		</div>
