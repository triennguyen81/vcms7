<div class="box box-info">
    <div class="box-header width-border">
        <i class="fa fa-bars text-light-blue"></i>
        <h3 class="box-title">{% lang seoservice_category_list = "Lĩnh vực" %}</h3>
    </div>
    <div class="box-body table-responsive">
        <table class="table table-responsive table-hover table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên</th>
                </tr>
            </thead>
            <tbody>
                {% for row in categories|slice(1) %}
                <tr>
                    <td>{{ row.getId }}</td>
                    <td>{{ row.getTitle }}</td>
                </tr>
                {% endfor %}
            </tbody>
        </table>
    </div><!-- .box-body -->
    <div class="box-footer">
        <div class="pull-right btn-group">
            <button type="button" class="btn btn-default"><i class="fa fa-close"></i> Bỏ qua</button>
            <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> Thêm</button>
        </div>
    </div>
</div><!-- .box-info -->
</form>
