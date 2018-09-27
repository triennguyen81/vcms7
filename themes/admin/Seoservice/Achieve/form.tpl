<form action="{{ MODULE_URL }}category/save/{{ category.getId }}" method="post">
<input type="hidden" name="parent_id" value="{{ category.getParentId }}" />
<div class="box box-info{{ category.getId is empty?' collapsed-box'}}">
    <div class="box-header width-border">
        <i class="fa fa-bars text-light-blue"></i>
        <h3 class="box-title">
        {% if category.getId %}{% lang seoservice_edit_category = 'Chỉnh sửa lĩnh vực'%}
        {% else %}{% lang seoservice_new_category = 'Thêm lĩnh vực' %}{% endif %}</h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i>
            </button>
        </div>
    </div>
    <div class="box-body table-responsive">
        <div class="col-lg-5">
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
            <table class="table table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Từ khoá</th>
                        <th style="width: 80px">Thứ hạng</th>
                        <th style="width: 90px">Tác vụ</th>
                    </tr>
                </thead>
                <tbody>
                    {% set totalRows = achieves|length %}
                    {% for achieve in achieves %}
                    <tr>
                        <td class="seo-achieve-no">{{ loop.index }}</td>
                        <td><input data-id="{{ achieve.keyword.getId }}" value="{{ achieve.keyword.getKeyword }}" type="text" class="seo-keyword-autosave form-control" /></td>
                        <td><input data-id="{{ achieve.getId }}" value="{{ achieve.getPosition }}" type="number" class="seo-position-autosave form-control" /></td>
                        <td>
                            <button data-url="{{ MODULE_URL }}achieve/delete" data-id="{{ achieve.getId }}" data-callback="deleteAchieve" data-title="{{ achieve.keyword.getKeyword }}" data-toggle="modal" data-target="#modal-confirm" tabindex=-1 title="{% lang noedit seoservice_btn_delete_row_title = 'Xoá hạng từ khoá này' %}" type="button" class="btn btn-danger" data-message="{% lang seoservice_achieve_delete_message = 'Từ khoá <b>%s</b> sẽ bị xoá khỏi lĩnh vực <b>%s</b>.' achieve.keyword.getKeyword category.getTitle %}"><i class="fa fa-close"></i></button>
                        </td>
                    </tr>
                    {% endfor %}
                    <tr>
                        <td class="seo-achieve-no">{{ totalRows+1 }}</td>
                        <td><input name="keywords[name][]" type="text" class="form-control" /></td>
                        <td><input name="keywords[position][]" type="number" class="form-control" /></td>
                        <td>
                            <button type="button" class="seo-achieve-btn-add btn btn-info"><i class="fa fa-plus"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="col-lg-7">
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
