<div id="path-panel" class="box box-info">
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
        <div class="form-group">
            <form action="{{ BASE_URL }}vsadmin.php?vs=seo/urlremoval" method="post" />
                <input type="hidden" name="path" value="{{ REQUEST.get('vs') }}" />
                <label>Hoặc xóa khỏi Google index</label>
                <div class="text-center">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-close"></i> Thực hiện</button>
                </div>
            </form>
        </div>
    </div>
</div>
