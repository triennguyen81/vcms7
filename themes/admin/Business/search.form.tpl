<form action="{{ MODULE_URL }}search" method="post">
<div class="row">
    <div class="col-md-3">
        <input name="title" type="text" class="form-control" placeholder="{% lang noedit business_search_name_placeholder = 'Nhập vào tên doanh nghiệp' %}" value="{{ REQUEST.get('title') }}" />
    </div>
    <div class="col-md-1">
        <div class="btn-group">
            <button type="submit" class="btn btn-primary btn-search">{% lang business_search_button = 'Tìm' %}</button>
        </div>
    </div>
</div>
</form>
