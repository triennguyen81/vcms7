<form action="{{ MODULE_URL }}search/all" method="post">
    <div class="col-md-3 col-xs-6 form-group">
        <label>{% lang pos_name = 'Cửa hàng' %}</label>
        <input name="store" value="{{ REQUEST.get('store') }}" type="text" class="form-control" placeholder="{% lang noedit pos_search_placeholder = 'Nhập tên cửa hàng, mô tả, địa chỉ' %}" />
    </div>
    <div class="col-md-2 col-sm-6 col-xs-6 form-group">
        <label>{% lang pos_phone = 'Điện thoại' %}</label>
        <div class="input-group">
            <div class="input-group-addon">
                 <i class="fa fa-phone"></i>
            </div>
            <input value="{{ REQUEST.get('phone') }}" name="phone" type="text" class="form-control" placeholder="{% lang noedit pos_phone_placeholder = '0123 456 789' %}" />
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12 form-group">
        <label>{% lang pos_created_date = 'Ngày tạo' %}</label>
        <div class="input-group">
            <div class="input-group-addon">
                 <i class="fa fa-calendar"></i>
            </div>
            <input placeholder="{% lang noedit pos_filter_created_date_placeholder = 'Chọn ngày khởi tạo' %}" id="pos-list-create-date" type="text" class="form-control" />
            <input name="date_range" type="hidden" id="pos-list-date-range" />
        </div>
    </div>
    <div class="col-md-3 col-xs-12 form-group">
        <label class="hidden-xs">&nbsp;</label>
        <div class="btn-group" style="display: block">
            <button type="submit" class="btn btn-info"><i class="fa fa-filter"></i> {% lang pos_btn_filter = 'Xem' %}</button>
            <a href="{{ MODULE_URL }}all" class="btn btn-default"><i class="fa fa-close"></i> {% lang pos_btn_cancel_filter = 'Bỏ lọc' %}</a>
        </div>
    </div>
</form>
