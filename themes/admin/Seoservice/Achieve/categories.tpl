<div class="box box-info">
    <div class="box-header width-border">
        <i class="fa fa-bars text-light-blue"></i>
        <h3 class="box-title">{% lang seoservice_category_list = 'Lĩnh vực' %}</h3>
    </div>
    <div class="box-body table-responsive">
        <table class="table table-responsive table-hover table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên</th>
                    <th style="width: 70px">Tác vụ</th>
                </tr>
            </thead>
            <tbody>
                {% for row in categories %}
                <tr>
                    <td>{{ row.getId }}</td>
                    <td>{{ row.getTitle }}</td>
                    <td class="btn-group btn-group-xs">
                        <a href="{{ MODULE_URL }}category/edit/{{ row.getId }}" class="btn btn-info"><i class="fa fa-edit"></i></a>
                        <button data-url="{{ MODULE_URL }}category/delete/{{ row.getId }}" data-title="{{ row.getTitle }}" data-toggle="modal" data-target="#modal-confirm" tabindex=-1 title="{% lang noedit seoservice_btn_delete_category_title = 'Xoá lĩnh vực này' %}" type="button" class="btn btn-danger" data-message="{% lang seoservice_category_delete_message = 'Lĩnh vực <b>%s</b> và các thành tích thuộc lĩnh vực này sẽ bị xoá khỏi hệ thống.' row.getTitle %}"><i class="fa fa-close"></i></button>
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
