<form action="{{ MODULE_URL }}search/all" method="post">
    <div class="col-md-3 form-group">
        <label>Cửa hàng</label>
        <input name="store" value="{{ REQUEST.get('store') }}" type="text" class="form-control" placeholder="Nhập tên cửa hàng, mô tả, địa chỉ" />
    </div>
    <div class="col-md-2 form-group">
        <label>Điện thoại</label>
        <div class="input-group">
            <div class="input-group-addon">
                 <i class="fa fa-phone"></i>
            </div>
            <input value="{{ REQUEST.get('phone') }}" name="phone" type="text" class="form-control" placeholder="0123 456 789" />
        </div>
    </div>
    <div class="col-md-3 form-group">
        <label>Ngày tạo</label>
        <div class="input-group">
            <div class="input-group-addon">
                 <i class="fa fa-calendar"></i>
            </div>
            <input placeholder="Chọn ngày khởi tạo" id="pos-list-create-date" type="text" class="form-control" />
            <input name="date_range" type="hidden" id="pos-list-date-range" />
        </div>
    </div>
    <div class="col-md-2 form-group">
        <label>&nbsp;</label>
        <div class="btn-group" style="display: block">
            <button type="submit" class="btn btn-info"><i class="fa fa-filter"></i> Xem</button>
            <a href="{{ MODULE_URL }}view/{{ accounting.getId }}" class="btn btn-default"><i class="fa fa-close"></i> Bỏ lọc</a>
        </div>
    </div>
</form>
