<div class="col-md-12">
    <form action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang seoservice_client_list = "Danh sách khách hàng" %}</h3>
            {% set creatorId = REQUEST.get('creator_id') %}
            {% if creatorId > 0 %}
            <a id="creator-name" title="{% lang noedit seoservice_view_all = "Bỏ chế độ lọc bởi người này" %}" class="btn btn-info" href="#"><i class="fa fa-close"></i> {{ users[creatorId].getFirstName }} {{ users[creatorId].getLastName }}</a>
            {% endif %}
            <div class="pull-right">
                <a href="{{ MODULE_URL }}create" class="btn btn-primary"><i class="fa fa-plus"></i> {% lang seoservice_btn_create_quotation = "Tạo báo giá mới" %}</a>
            </div>
        </div>
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th style="width: 20px"><input name="chkAll" class="minimal" type="checkbox"></th>
                    <th>ID</th>
                    <th>{% lang seoservice_client_name = "Tên khách hàng" %}</th>
                    <th>{% lang seoservice_client_email = "Email" %}</th>
                    <th>{% lang seoservice_client_phone = "Điện thoại" %}</th>
                    {% set isCreatorOutput = false %}
                    {% if ADMIN.isRoot or ADMIN.hasPermission('seoservice/client/all') %}
                    <th>{% lang seoservice_client_creator = "Người tạo" %}</th>
                    {% set isCreatorOutput = true %}
                    {% endif %}
                    <th>{% lang seoservice_client_total_website = "Tổng website" %}</th>
                    <th>{% lang seoservice_client_total_quotation = "Tổng báo giá" %}</th>
                    <th style="width: 40px">{% lang seoservice_edit_action = "Sửa" %}</th>
                    {% hasperm 'seoservice/client/delete' %}<th style="width: 40px"><hasperm>{% lang rest_delete_action = "Xoá" %}</hasperm></th>{% endperm %}
                </tr>
                {% for item in clients %}
                <tr>
                    <td>
                        <input name="chkId[]" class="minimal chk_file_types_item" type="checkbox" value="{{ menu.getId }}">
                    </td>
                    <td>{{ item.getId }}</td>
                    <td>{{ item.getName }}</td>
                    <td>{{ item.getEmail }}</td>
                    <td>{{ item.getPhone }}</td>
                    {% if isCreatorOutput %}
                    <td><a title="{% lang noedit seoservice_view_by_creator = "Xem báo giá của người này" %}" href="{{ MODULE_URL }}&creator_id={{ item.getCreatorId }}">{{ users[item.getCreatorId].getFirstName }}</a></td>
                    {% endif %}
                    <td>{{ item.totalWebsite }}</td>
                    <td>{{ item.totalQuotation }}
                        {% if item.lastWebsiteId > 0 and item.lastQuotationTime > 0 %}
                        <a title="{% lang seoservice_view_last_quotation = "Xem lần báo giá cuối" %}" href="{{ MODULE_URL }}viewquotation/{{ item.lastWebsiteId }}/{{ item.lastQuotationTime }}"><i class="fa fa-newspaper-o"></i></a>
                        {% endif %}
                    </td>
                    <td><a title="{% lang noedit seoservice_edit_title = "Chỉnh sửa thông tin" %}" href="{{ MODULE_URL }}edit/{{ item.getId() }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                    {% hasperm 'seoservice/client/delete' %}<td><hasperm><a title="{% lang noedit seoservice_client_delete_title = "Xoá khách hàng này" %}" data-objact="delete" data-objname="{{ item.getName }}" data-objid="{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></hasperm></td>{% endperm %}
                </tr>
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            <div class="btn-group">
                {% hasperm 'seoservice/client/delete' %}<button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_button_delete_title = "Xóa hết các mục đã chọn" %}"><i class="fa fa-remove"></i> {% lang global_button_delete = "Xóa" %}</button>{% endperm %}
            </div>
            <div class="pull-right">
                {% include 'partials/paging.tpl' %}
            </div>
        </div>
    </div><!-- .box-info -->
    </form>
</div>
