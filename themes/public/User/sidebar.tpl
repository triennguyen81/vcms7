<div class="panel panel-info">
	<div class="panel-heading">
		<p>
			<a href="{{ MODULE_URL }}" title="{% lang user_account_management = 'Quản lý tài khoản thành viên' %}">
				{% lang user_account_management = 'Quản lý tài khoản thành viên' %}
			</a>
		</p>
		<h4>{{ userLogined.getName }}</h4>
	</div>
	<div class="panel-body">
		<ul class="list-group">
			<li class="list-group-item{{ REQUEST.vs(1) == 'account' ? ' active' }}">
				<a href="{{ MODULE_URL }}account" title="{% lang user_account_info = 'Thông tin tài khoản' %}">
					<i class="fa fa-user" aria-hidden="true"></i> {% lang user_account_info = 'Thông tin tài khoản' %}
				</a>
			</li>
			<li class="list-group-item{{ REQUEST.vs(1) == 'order' ? ' active' }}">
				<a href="{{ BASE_URL }}order/history" title="{% lang user_order_management = 'Quản lý đơn hàng' %}">
					<i class="fa fa-shopping-cart" aria-hidden="true"></i> {% lang user_order_management = 'Quản lý đơn hàng' %}
				</a>
			</li>
			<li class="list-group-item{{ REQUEST.vs(1) == 'object' ? ' active' }}">
				<a href="{{ MODULE_URL }}object/product" title="{% lang user_product_like = 'Sản phẩm yêu thích' %}">
					<i class="fa fa-heart" aria-hidden="true"></i> {% lang user_product_like = 'Sản phẩm yêu thích' %}
				</a>
			</li>
			<li class="list-group-item">
				<a href="{{ MODULE_URL }}logout" title="{% lang global_logout = 'Thoát' %}">
                    <i class="fa fa-sign-out" aria-hidden="true"></i> {% lang global_logout = 'Thoát' %}
                </a>
			</li>
		</ul>
	</div>
</div>