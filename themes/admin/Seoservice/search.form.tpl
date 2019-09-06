 <div class="container" style=" margin-left:0px">
 <form action="{{ MODULE_URL }}search" method="post" class="pull-left form-inline">
    <input id="search_title" name="name" type="text" class="form-control" placeholder="{% lang seoservice_search_name_placeholder = 'Nhập tên khách hàng' %}" value="{{ REQUEST.get('name') }}" />
    <input id="search_title" name="email" type="text" class="form-control" placeholder="{% lang seoservice_search_email_placeholder = 'Nhập email khách hàng' %}" value="{{ REQUEST.get('email') }}" />
    <input id="search_title" name="owner" type="text" class="form-control" placeholder="{% lang seoservice_search_owner_placeholder = 'Nhập chủ sở hữu' %}" value="{{ REQUEST.get('owner') }}" />
    <input id="search_title" name="phone" type="text" class="form-control" placeholder="{% lang seoservice_search_phone_placeholder = 'Nhập số điện thoại' %}" value="{{ REQUEST.get('phone') }}" />
    <div class="input-group">
        <span class="input-group-btn">
            <button type="submit" class="btn btn-default">
                <i class="fa fa-search"></i> {% lang global_search = 'Tìm' %}
            </button>
        </span>
    </div>
</form>
</div>