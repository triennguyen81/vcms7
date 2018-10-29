<div class="col-md-12">
    <form action="{{ MODULE_URL }}" method="post">
        <div class="box box-info collapsed-box">
            <div class="box-header with-border">
                <h3 class="box-title">{% lang collaborator_filter = 'Lọc Cộng Tác Viên' %}</h3>
                <div class="box-tools pull-right">
                    <button type="button" class="btn btn-default" data-widget="collapse">Lọc</button>
                    {#<button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>#}
                </div>
            </div>
            <div class="box-body">
                <div class="row" id="filter">
                    <div class="col-md-3 form-group">
                        <label for="search-name">{% lang collaborator_name = 'Họ Tên' %}</label>
                        <input id="search-name" value="{{ filters['name'] }}" name="name" type="text" class="filter-input form-control" />
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="search-email">Email</label>
                        <input id="search-email" value="{{ filters['email'] }}" name="email" type="text" class="filter-input form-control" />
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="search-phone">{% lang collaborator_phone = 'Điện thoại' %}</label>
                        <input id="search-phone" value="{{ filters['phone'] }}" name="phone" type="text" class="filter-input form-control" />
                    </div>
                    <div class="col-md-5 form-group">
                        <label for="search-address">{% lang collaborator_address = 'Địa chỉ' %}</label>
                        <input id="search-address" value="{{ filters['search'] }}" name="search" type="text" class="filter-input form-control" />
                    </div>
                    <div class="col-md-12">
                        <div class="pull-right">
                            <button id="btn-apply-filter" type="submit" class="btn btn-info">{% lang collaborator_filter_btn_apply = 'Áp dụng' %}</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
