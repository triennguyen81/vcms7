<div class="box box-info">
    <div class="box-header width-border">
        <i class="fa fa-bars text-light-blue"></i>
        <h3 class="box-title">{% lang business_service_group_list = 'Danh sách nhóm' %}</h3>
    </div>
    <div class="box-body table-responsive no-padding">
        <table class="table table-responsive table-hover table-striped">
            <tr>
                
                <th style="width: 50px">{% lang global_code = 'Mã' %}</th>
                <th> {% lang global_name = 'Tên' %}</th>
                <th> {% lang global_type = 'Loại' %}</th>
                <th> {% lang global_description = 'Mô tả' %}</th>
                
                <th style="width: 80px">{% lang global_status = 'Trạng thái' %}</th>
                <th style="width: 100px">{% lang global_action = 'Tác vụ' %}</th>
            </tr>
            {% for item in items %}
            <tr>
                <td>
                    {{ item.getCode}}
                </td>
                <td>
                    {{ item.getName}}
                </td>
                <td>
                    {{ item.getType == 1 ? 'DV CNTT':'SP CNTT'}}
                </td>
                <td>
                    {{ item.getDescription}}
                </td>
                
                <td><a class="vs-status" data-id="{{ item.getId }}" data-status={{ item.getStatus?'true':'false' }} href="#" title="{% if item.getStatus %}{% lang global_btn_status_enable = 'Trạng thái đang được bật, bấm vào đây để TẮT' %}{% else %}{% lang global_btn_status_disable = 'Trạng thái đang được tắt, bấm vào đây để BẬT' %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ item.getStatus?'on':'off' }}"></i></a></td>
                <td class="btn-group">
                    <a href="{{ MODULE_URL }}editservicegroup/{{ item.getId }}" class="btn btn-default"><i class="fa fa-edit"></i></a>
                    <a data-url="{{ MODULE_URL }}deleteservicegroup/{{ item.getId }}" data-title="{{ item.getAddress }}" data-toggle="modal" data-target="#modal-confirm" href="#" class="btn btn-danger"><i class="fa fa-close"></i></a>
                </td>
            </tr>
                
            {% endfor %}
        </table>
    </div><!-- .box-body -->
    <div class="box-footer">

    </div>
</div><!-- .box-info -->
