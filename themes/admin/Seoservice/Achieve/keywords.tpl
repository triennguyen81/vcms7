<form action="{{ MODULE_URL }}achieve/savekeyword" method="post">
<input value="{{ category.getId }}" type="hidden" name="category_id" />
<div class="box box-info">
    <div class="box-header width-border">
        <i class="fa fa-bars text-light-blue"></i>
        <h3 class="box-title">{{ category.getTitle }}</h3>
        <div class="pull-right">
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Lưu</button>
        </div>
    </div>
    <div class="box-body table-responsive">
        <table class="table table-responsive table-hover table-striped">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Từ khoá</th>
                    <th style="width: 150px">Thứ hạng</th>
                    <th style="width: 90px">Tác vụ</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="seoservice-achieve-keyword-no">1</td>
                    <td><input name="name[]" type="text" class="form-control" /></td>
                    <td><input name="position[]" type="number" class="form-control" /></td>
                    <td>
                        <button type="button" class="seoservice-achieve-keyword-btn-add btn btn-info"><i class="fa fa-plus"></i></button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div><!-- .box-body -->
    <div class="box-footer">
        <div class="pull-right">
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Lưu</button>
        </div>
    </div>
</div><!-- .box-info -->
</form>
