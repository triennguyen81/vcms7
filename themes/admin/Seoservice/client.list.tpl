<div class="col-md-12">
    <form action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang seoservice_client_list = 'Danh sách khách hàng' %}</h3>
            {% set creatorId = REQUEST.get('creator_id') %}
            {% if creatorId > 0 %}
            <a id="creator-name" title="{% lang noedit seoservice_view_all = 'Bỏ chế độ lọc bởi người này' %}" class="btn btn-info" href="#"><i class="fa fa-close"></i> {{ users[creatorId].getFirstName }} {{ users[creatorId].getLastName }}</a>
            {% endif %}
            <div class="pull-right btn-group">
                <button data-toggle="modal" data-target="#modal-client-transfer" type="button" class="btn btn-default"><i class="fa fa-mail-forward"></i></button>
                <a href="{{ MODULE_URL }}create" class="btn btn-primary"><i class="fa fa-plus"></i> {% lang seoservice_btn_create_quotation = 'Tạo báo giá mới' %}</a>
            </div>
        </div>
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th style="width: 20px"><input name="chkAll" class="minimal" type="checkbox"></th>
                    <th>ID</th>
                    <th>{% lang seoservice_client_name = 'Tên khách hàng' %}</th>
                    <th>{% lang seoservice_client_email = 'Email' %}</th>
                    <th>{% lang seoservice_client_phone = 'Điện thoại' %}</th>
                    {% set isCreatorOutput = false %}
                    {% if ADMIN.isRoot or ADMIN.hasPermission('seoservice/client/all') %}
                    <th>{% lang seoservice_client_owner = 'Sở hữu' %}</th>
                    {% set isCreatorOutput = true %}
                    {% endif %}
                    <th>{% lang seoservice_client_total_website = 'Tổng website' %}</th>
                    <th>{% lang seoservice_client_total_quotation = 'Tổng báo giá' %}</th>
                    <th style="width: 160px">{% lang global_action = 'Tác vụ' %}</th>
                </tr>
                {% for item in clients %}
                <tr>
                    <td>
                        <input name="chkId[]" class="minimal chk_file_types_item" type="checkbox" value="{{ menu.getId }}">
                    </td>
                    <td>{{ item.getId }}</td>
                    <td>
                        <strong>{{ item.getName }}</strong><p class="help-block">Tạo bởi {{ creators[item.getCreatorId].getFirstName }}</p>
                    </td>
                    <td>{{ item.getEmail }}</td>
                    <td>{{ item.getPhone }}</td>
                    {% if isCreatorOutput %}
                    <td><a title="{% lang noedit seoservice_view_by_creator = 'Xem báo giá của người này' %}" href="{{ MODULE_URL }}&owner_id={{ item.getOwnerId }}">{{ owners[item.getOwnerId].getFirstName }}</a></td>
                    {% endif %}
                    <td>{{ item.totalWebsite }}</td>
                    <td>{{ item.totalQuotation }}
                        {% if item.lastWebsiteId > 0 and item.lastQuotationTime > 0 %}
                        <a title="{% lang seoservice_view_last_quotation = 'Xem lần báo giá cuối' %}" href="{{ MODULE_URL }}viewquotation/{{ item.lastWebsiteId }}/{{ item.lastQuotationTime }}"><i class="fa fa-newspaper-o"></i></a>
                        {% endif %}
                    </td>
                    <td class="btn-group">
                        {#{% hasperm 'seoservice/client/transfer' %}<a data-name="{{ item.getName }}" data-id="{{ item.getId }}" class="btn btn-info" title="{% lang noedit seoservice_transfer_title = 'Chuyển quyền sở hữ' %}" href="#" data-toggle="modal" data-target="#modal-client-transfer"><i class="fa fa-user"></i></a>{% endperm %}#}
                        <a class="btn btn-info" title="{% lang noedit seoservice_edit_title = 'Chỉnh sửa thông tin' %}" href="{{ MODULE_URL }}edit/{{ item.getId }}"><i class="fa fa-edit"></i></a>
                        {% hasperm 'seoservice/client/delete' %}<a data-url="{{ MODULE_URL }}delete/{{ item.getId }}" class="btn btn-danger" title="{% lang noedit seoservice_client_delete_title = 'Xoá khách hàng này' %}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="fa fa-close"></i></a>{% endperm %}
                    </td>
                </tr>
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            <div class="btn-group">
                {% hasperm 'seoservice/client/delete' %}<button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_button_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i> {% lang global_button_delete = 'Xóa' %}</button>{% endperm %}
            </div>
            <div class="pull-right">
                {% include 'partials/paging.tpl' %}
            </div>
        </div>
    </div><!-- .box-info -->
    </form>
</div>
