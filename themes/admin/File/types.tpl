{% extends 'layout.tpl' %}
{% block custom_css %}
<!-- Bootstrap-Iconpicker -->
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/css/bootstrap-iconpicker.min.css"/>
{% endblock %}
{% block header %}{{ LANG.t(REQUEST.vs(0) ~ '_types_header',"Quản lý loại file") }} {% endblock %}
{% block body %}
<div class="col-md-4">
    <form action="{{ MODULE_URL }}types/{{ fileType.getId ? fileType.getId }}" method="post">
    <div class="box box-info">
        <div class="box-header with-border">
            {% if not fileType.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">{% if not fileType.getId %}{{ LANG.t(REQUEST.vs(0) ~ '_types_create',"Tạo loại file mới") }}
                {% else %}{{ LANG.t(REQUEST.vs(0) ~ '_types_edit',"Chỉnh sửa loại file") }}<b>{{ fileType.admin_menus_title }}</b>{% endif %}
            </h3>
        </div>
        <div class="box-body">
            <div class="form-group">
                <label>{{ LANG.t(REQUEST.vs(0) ~ '_type_name',"Tên loại file") }}</label>
                <input type="text" class="form-control" name="file_types_name" value="{{ fileType.getName }}" />
            </div>
            <div class="form-group">
                <label>{{ LANG.t(REQUEST.vs(0) ~ '_types_extensions',"Phần mở rộng của file") }}</label>
                <textarea class="form-control" name="file_types_extensions">{{ fileType.getExtensions }}</textarea>
                <p class="help-block">{{ LANG.t(REQUEST.vs(0) ~ '_types_extensions_help',"Các phần mở rộng phải được viết cách nhau bởi dấu phẩy") }}</p>
            </div>
            <div class="form-group">
                <label>{{ LANG.t(REQUEST.vs(0) ~ '_types_icon',"Biểu tượng") }}</label>
                <!-- Button tag -->
                <div id="file_types_icon" data-icon="{{ fileType.getIcon }}" role="iconpicker" data-footer="false" name="file_types_icon" data-iconset="fontawesome" data-rows="2" data-cols="12" data-unselected-class="btn-info">
                </div>
            </div>
            <div class="row">
                <div class="col-xs-2"><label>{{ LANG.t(REQUEST.vs(0) ~ '_types_order',"Thứ tự") }}</label>
                <input type="text" class="form-control" name="file_types_order" value="{{ fileType.getOrder }}" /></div>
                <div class="col-xs-1">&nbsp;</div>
                <div class="col-xs-4"><label>{{ LANG.t(REQUEST.vs(0) ~ '_types_status',"Trạng thái") }}</label>
                    <div class="checkbox">
                      <input class="minimal" type="checkbox" name="file_types_status"{{ fileType.getStatus ? ' checked="checked"' }}> {{ LANG.t('global_active',"Kích hoạt") }}
                  </div></div>
            </div>
        </div>
        <div class="box-footer">
            <button type="submit" name="submit" class="btn btn-primary">
                {% if not fileType.getId %}{{ LANG.t('global_add',"Thêm mới") }}
                {% else %}{{ LANG.t('global_edit',"Sửa") }}{% endif %}
            </button>
            {% if not fileType.getId %}<button type="reset" class="btn btn-default pull-right">{{ LANG.t('global_cancel_button',"Bỏ qua") }}</button>
            {% else %}<button type="submit" name="cancel" value="1" class="btn btn-default pull-right">{{ LANG.t('global_cancel_button',"Bỏ qua") }}</button>{% endif %}
        </div>
    </div>
    </form>
</div>

<div class="col-md-8">
    <form role="form" action="{{ MODULE_URL }}types/MultiUpdate" method="post">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{{ LANG.t(REQUEST.vs(0) ~ '_types_list',"Danh sách loại file") }}</h3>
        </div>
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th style="width: 20px"><input name="chkAll" id="pick_all_file_types" class="minimal" type="checkbox"></th>
                    <th>{{ LANG.t(REQUEST.vs(0) ~ '_types_name', 'Tên loại file') }}</th>
                    <th>{{ LANG.t(REQUEST.vs(0) ~ '_types_extensions',"Phần mở rộng") }}</th>
                    <th style="width: 100px">{{ LANG.t('global_order',"Thứ tự") }}</th>
                    <th style="width: 100px">{{ LANG.t('global_status',"Trạng thái") }}</th>
                    <th style="width: 40px">{{ LANG.t('global_edit',"Sửa") }}</th>
                    <th style="width: 40px">{{ LANG.t('global_delete',"Xoá") }}</th>
                </tr>
                {% for type in listTypes %}
                    <tr>
                        <td>
                            <input name="chkId[]" class="minimal chk_file_types_item" type="checkbox" value="{{ type.file_types_id }}">
                        </td>
                        <td>{{ type.getName }}</td>
                        <td>{{ type.getExtensions }}</td>
                        <td>
                            <input type="text" class="form-control" value="{{ type.getOrder }}" />
                        </td>
                        <td id="td-{{ type.getId }}">{% if type.getStatus %}<a href="javascript:setStatus({{ type.getId }},'disable')" title="{{ LANG.t(REQUEST.vs(0) ~ '_types_btn_active',"Loại file này đang được kích hoạt, bấm vào đây để TẮT") }}"><i class="fa fa-2x fa-toggle-on">
                            {% else %}<a href="javascript:setStatus({{ type.getId }},'enable')" title="{{ LANG.t(REQUEST.vs(0) ~ '_types_btn_disable',"Loại file này đang bị vô hiệu hóa, bấm vào đây để BẬT") }}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a></td>
                        <td>
                            <a href="{{ MODULE_URL }}types/{{ type.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a>
                        </td>
                        <td>
                            <a data-objact="delete" data-objname="{{ type.getTitle }}" data-objid="{{ type.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a>
                        </td>
                    </tr>
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            <div class="col-md-1 no-padding">
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1"><i class="fa fa-remove"></i> {{ LANG.t('global_button_multi_delete', "Xóa hết các mục đã chọn") }}</button>
            </div><!-- .col-md-1 -->
        </div><!-- .box-footer -->
    </div><!-- .box -->
    </form>
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
<!-- Bootstrap-Iconpicker Iconset for Font Awesome -->
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/js/iconset/iconset-fontawesome-4.2.0.min.js"></script>
<!-- Bootstrap-Iconpicker -->
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/js/bootstrap-iconpicker.min.js"></script>
<script type="text/javascript">
    $('#file_types_icon').on('change',function(e) { $('input[name=file_types_icon]').val(e.icon); });
    {% if fileType.getId %}$('input[name=file_types_icon]').val('{{ fileType.getIcon }}');{% endif %}
</script>
<script type="text/javascript">
checkAll();

function setStatus(id, status) {
    var url = '{{ MODULE_URL }}' + status;
    $.get(url,{ item_id: id })
    .done(function(data) {
        if(data == 'true') {
            var html = '';
            var msg = '';
            if(status=='disable') {
                msg = '{{ LANG.t(REQUEST.vs(0) ~ '_types_disable_success',"Vô hiệu hóa loại file thành công") }}';
                html = '<a href="javascript:setStatus(' + id + ',\'enable\')" title="{{ LANG.t(REQUEST.vs(0) ~ '_types_btn_disable',"Loại file này đang bị vô hiệu hóa, bấm vào đây để BẬT") }}"><i class="fa fa-2x fa-toggle-off"></i></a>';
            }
            else {
                msg = '{{ LANG.t(REQUEST.vs(0) ~ '_types_enable_success',"Kích hoạt loại file thành công") }}';
                html = '<a href="javascript:setStatus(' + id + ',\'disable\')" title="{{ LANG.t(REQUEST.vs(0) ~ '_types_btn_active',"Loại file này đang được kích hoạt, bấm vào đây để TẮT") }}"><i class="fa fa-2x fa-toggle-on"></i></a>';
            }
            notie.alert(1,msg,3);
            $('#td-'+id).html(html);
        }
        else {
            notie.alert(3,data,3);
        }
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
}
</script>
{% endblock %}
