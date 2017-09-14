<form action="{{ MODULE_URL }}category/save/{{ category.getId }}" method="post">
<input type="hidden" name="parent_id" value="{{ category.getParentId }}" />
<div class="box box-info{{ category.getId is empty?' collapsed-box'}}">
    <div class="box-header width-border">
        <i class="fa fa-bars text-light-blue"></i>
        <h3 class="box-title">
        {% if category.getId %}{% lang seoservice_edit_category = 'Chỉnh sửa lĩnh vực'%}
        {% else %}{% lang seoservice_new_category = "Thêm lĩnh vực" %}{% endif %}</h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i>
            </button>
        </div>
    </div>
    <div class="box-body table-responsive">
        <div class="col-lg-4">
            <div class="form-group">
                <label>Lĩnh vực <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                <input value="{{ category.getTitle }}" name="title" type="text" class="form-control" />
                <p class="help-block">Ví dụ: Du lịch, Thời trang,...</p>
            </div>
            <div class="form-group">
                <label>SE Domain <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                <input value="{{ category.getSeDomain }}" name="se_domain" type="text" class="form-control" />
                <p class="help-block">Ví dụ: google.com, google.com.vn...</p>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="form-group">
                <label>Mô tả</label>
                <textarea name="intro" class="vcms-rte">{{ category.getIntro }}</textarea>
            </div>
        </div>
    </div><!-- .box-body -->
    <div class="box-footer">
        <div class="pull-right btn-group">
            <a href="{{ MODULE_URL }}achieve" class="btn btn-default"><i class="fa fa-close"></i> Bỏ qua</a>
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Lưu</button>
        </div>
    </div>
</div><!-- .box-info -->
</form>
