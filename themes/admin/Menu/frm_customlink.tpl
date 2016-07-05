<div class="panel box box-success">
    <div class="box-header with-border">
        <h4 class="box-title">
            <a data-toggle="collapse" data-parent="#accordion" href="#collapseThree">
                {{ LANG.t('menu_custom_link',"Liên kết tuỳ chỉnh") }}
            </a>
        </h4>
    </div>
    <div id="collapseThree" class="panel-collapse collapse in">
        <form action="{{ MODULE_URL }}customlink" method="post" id="frm-customlink" name="frm-customlink">
            <div class="box-body form-horizontal">
                <div class="form-group">
                    <label for="menus_title" class="col-sm-2 control-label">{{ LANG.t('menus_title',"Tiêu đề") }}</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="menus_title" name="menus_title" placeholder="{{ LANG.t('menus_title_placeholder',"Nhập vào tiêu đề") }}">
                    </div>
                </div>
                <div class="form-group">
                    <label for="menus_custom_links_url" class="col-sm-2 control-label">{{ LANG.t('menus_url',"Link") }}</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="menus_custom_links_url" name="menus_custom_links_url" placeholder="{{ LANG.t('menus_url_placeholder',"http://") }}">
                    </div>
                </div>
            </div>
            <div class="box-footer">
                <button class="btn btn-primary pull-right">{{ LANG.t('menu_btn_add',"Thêm") }}</button>
            </div>
        </form>
    </div>
</div>
