<form action="{{ MODULE_URL }}MultiUpdate" method="post">
<div class="box box-info">
    <div class="box-header width-border">
        <i class="fa fa-bars text-light-blue"></i>
        <h3 class="box-title">{% lang stock_exchange_current_list = 'Danh sách sàn' %}</h3>
    </div>
    <div class="box-body table-responsive no-padding">
        <table class="table table-responsive table-hover table-striped">
            <tr>
                <th style="width: 20px">&nbsp;</th>
                <th>{% lang stock_exchange_code = 'Sàn' %}</th>
                <th style="width: 100px">{% lang global_action = 'Tác vụ' %}</th>
            </tr>
            {% for item in exchanges %}
            <tr>
                <td>{{ item.getId }}</td>
                <td>
                    <b><a title="{% lang noedit stock_exhcnage_code_edit_hint = 'Bấm vào đây để chỉnh sửa mã sàn' %}" data-name="code" class="editable-text" data-type="text" data-pk="{{ item.getId }}" data-value="{{ item.getCode }}" data-url="{{ MODULE_URL }}exchangequickedit/code" href="javascript:void(0);">{{ item.getCode }}</a></b> / 
                    <b><a title="{% lang noedit stock_exhcnage_name_edit_hint = 'Bấm vào đây để chỉnh sửa tên' %}" data-name="name" class="editable-text" data-type="text" data-pk="{{ item.getId }}" data-value="{{ item.getName }}" data-url="{{ MODULE_URL }}exchangequickedit/name" href="javascript:void(0);">{{ item.getName }}</a></b><br />
                    <p class="help-block">{{ item.getDescription }}</p>
                </td>
                <td class="btn-group">
                    <a href="{{ MODULE_URL }}edit/{{ item.getId }}" class="btn btn-info"><i class="fa fa-edit"></i></a>
                    <a data-url="{{ MODULE_URL }}delete/{{ item.getId }}" data-title="{{ item.getCode }}" data-toggle="modal" data-target="#modal-confirm" href="#" class="btn btn-danger"><i class="fa fa-close"></i></a>
                </td>
            </tr>
            {% endfor %}
        </table>
    </div><!-- .box-body -->
    <div class="box-footer">

    </div>
</div><!-- .box-info -->
</form>
