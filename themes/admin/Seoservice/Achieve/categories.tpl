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
                    <th style="width: 90px">Tác vụ</th>
                </tr>
            </thead>
            <tbody>
                {% for row in categories|slice(1) %}
                <tr>
                    <td>{{ row.getId }}</td>
                    <td>{{ row.getTitle }}</td>
                    <td class="btn-group btn-group-xs">
                        <a href="{{ MODULE_URL }}category/addkeyword/{{ row.getId }}" class="btn btn-info"><i class="fa fa-search-plus"></i></a>
                        <a href="{{ MODULE_URL }}category/edit/{{ row.getId }}" class="btn btn-info"><i class="fa fa-edit"></i></a>
                        <a href="{{ MODULE_URL }}category/delete/{{ row.getId }}" class="btn btn-danger"><i class="fa fa-close"></i></a>
                    </td>
                </tr>
                {% endfor %}
            </tbody>
        </table>
    </div><!-- .box-body -->
    <div class="box-footer">
    </div>
</div><!-- .box-info -->
</form>
