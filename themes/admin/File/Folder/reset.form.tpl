<form id="frm-reset" action="{{ MODULE_URL }}folder/reset" method="post" class="form-horizontal">
<div class="form-group">
    <div class="col-md-12">
        Chức năng này sẽ <b>thiết lập lại toàn bộ cấu trúc thư mục trong hệ thống</b>. Chỉ sử dụng khi cấu trúc nhị phân bị hỏng.
Sau khi bấm nút thực hiện, hệ thống sẽ tự động xử lý và refresh trang cho đến khi hoàn thành. Vui lòng nhập thông số xử lý dưới đây trước khi bấm thực hiện.
    </div>
</div>
<div class="form-group">
    <label class="col-sm-4 control-label">Số folder xử lý mỗi lần</label>
    <div class="col-sm-8">
        <input type="text" name="max" value="50" class="form-control" />
    </div>
</div>
<div class="form-group">
	<div class="col-xs-12">
        <button class="btn btn-primary pull-right" type="submit">{% lang file_import_btn = 'Thực hiện' %}</button>
    </div>
</div>
</form>
