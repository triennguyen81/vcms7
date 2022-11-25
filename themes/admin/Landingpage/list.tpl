 <form action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang langingpage_list = 'Danh sách langingpage' %}</h3>
            <div id="sticker" class="btn-group">
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i> {% lang global_btn_delete = 'Xóa' %}</button>
            </div>
        </div>
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th style="width: 20px"><input name="chkAll" class="minimal" type="checkbox"></th>
                    <th>{% lang langingpage_name = 'Tên' %}</th>
                    <th>{% lang langingpage_domain = 'Domain' %}</th>
                    <th>{% lang langingpage_theme = 'Giao diện' %}</th>
                    <th>{% lang langingpage_description = 'Mô tả' %}</th>
                    <th style="width: 80px">{% lang adminmenu_status = 'Trạng thái' %}</th>
                    <th style="width: 40px">{% lang adminmenu_edit_action = 'Sửa' %}</th>
                    <th style="width: 40px">{% lang adminmenu_delete_action = 'Xoá' %}</th>
                </tr>
                {% for row in landingpages %}
                <tr>
                    <td>
                        <input name="chkId[]" class="minimal chk_file_types_item" type="checkbox" value="{{ row.getId }}">
                    </td>
                    <td><b>{{ row.getTitle }}</b>
                    </td>
                    <td>{{ row.getDomain}}</td>
                    <td>{{ row.getTheme }}</td>
                    <td>{{ row.getDescription }}</td>
                    {% hasperm 'landingpage/changeorder' %}
                        <td id="td-{{ row.getId }}">
                            <hasperm>
                                <a class="vs-status" data-id="{{ row.getId }}" data-status={{ row.getStatus?'true':'false' }} href="#" title="{% if row.getStatus %}{% lang global_btn_status_enable = 'Trạng thái đang được bật, bấm vào đây để TẮT' %}{% else %}{% lang global_btn_status_disable = 'Trạng thái đang được tắt, bấm vào đây để BẬT' %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ row.getStatus?'on':'off' }}"></i></a>
                            </hasperm>
                        </td>
                    {% endperm %}
                    <td><a href="{{ MODULE_URL }}edit/{{ row.getId() }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                    <td><a data-url="{{ MODULE_URL }}delete/{{ row.getId() }}" data-title="{{ row.getTitle }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                </tr>
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">

        </div>
    </div><!-- .box-info -->
    </form>