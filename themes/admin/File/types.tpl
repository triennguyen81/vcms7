{% extends 'layout.tpl' %}
{% block custom_css %}
<!-- Bootstrap-Iconpicker -->
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/css/bootstrap-iconpicker.min.css"/>
{% endblock %}
{% block header %}{{ LANG.t(REQUEST.vs(0) ~ '_types_header',"Quản lý loại file") }} {% endblock %}
{% block body %}
<div class="col-md-4">
    <form action="{{ MODULE_URL }}{% if not edit %}index{% else %}edit{% endif %}" method="post">
    <div class="box box-info">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">{% if not edit %}{{ LANG.t(REQUEST.vs(0) ~ '_types_create',"Tạo loại file mới") }}
                {% else %}{{ LANG.t(REQUEST.vs(0) ~ '_types_edit',"Chỉnh sửa loại file: ") }}<b>{{ fileType.admin_menus_title }}</b>{% endif %}
            </h3>
        </div>
        <div class="box-body">
            {% if fileType.file_types_id %}<input type="hidden" name="file_types_id" value="{{ fileType.file_types_id }}" />{% endif %}
            <div class="form-group">
                <label>{{ LANG.t(REQUEST.vs(0) ~ '_type_name',"Tên loại file") }}</label>
                <input type="text" class="form-control" name="file_types_name" value="{{ fileType.file_types_name }}" />
            </div>
            <div class="form-group">
                <label>{{ LANG.t(REQUEST.vs(0) ~ '_types_extensions',"Phần mở rộng của file") }}</label>
                <textarea class="form-control" name="file_types_extensions">{{ fileType.file_types_extensions }}</textarea>
                <p class="help-block">{{ LANG.t(REQUEST.vs(0) ~ '_types_extensions_help',"Các phần mở rộng phải được viết cách nhau bởi dấu phẩy") }}</p>
            </div>
            <div class="form-group">
                <label>{{ LANG.t(REQUEST.vs(0) ~ '_types_icon',"Biểu tượng") }}</label>
                <!-- Button tag -->
                <div id="file_types_icon" data-icon="{{ fileType.file_types_icon }}" role="iconpicker" data-footer="false" name="file_types_icon" data-iconset="fontawesome" data-rows="2" data-cols="12" data-unselected-class="btn-info">
                </div>
            </div>
            <div class="row">
                <div class="col-xs-2"><label>{{ LANG.t(REQUEST.vs(0) ~ '_types_order',"Thứ tự") }}</label>
                <input type="text" class="form-control" name="file_types_order" value="{{ fileType.file_types_order }}" /></div>
                <div class="col-xs-1">&nbsp;</div>
                <div class="col-xs-4"><label>{{ LANG.t(REQUEST.vs(0) ~ '_types_status',"Trạng thái") }}</label>
                    <div class="checkbox">
                      <input type="checkbox" name="file_types_status"{% if fileType.file_types_status %} checked{% endif %}> {{ LANG.t('global_active',"Kích hoạt") }}
                  </div></div>
            </div>
        </div>
        <div class="box-footer">
            <button type="submit" name="submit" class="btn btn-primary">
                {% if not edit %}{{ LANG.t('global_add',"Thêm mới") }}
                {% else %}{{ LANG.t('global_edit',"Sửa") }}{% endif %}
            </button>
            {% if not edit %}<button type="reset" class="btn btn-default pull-right">{{ LANG.t('global_cancel_button',"Bỏ qua") }}</button>
            {% else %}<button type="submit" name="cancel" value="1" class="btn btn-default pull-right">{{ LANG.t('global_cancel_button',"Bỏ qua") }}</button>{% endif %}
        </div>
    </div>
    </form>
</div>

<div class="col-md-8">
    <form id="frm_list_setting_{{ group.setting_groups_key }}" role="form" action="{{ MODULE_URL }}MultiUpdate{{ REQUEST.vs(1) == 'group' ? '/group/' ~ REQUEST.vs(2) }}" method="post">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{{ LANG.t(REQUEST.vs(0) ~ '_types_list',"Danh sách loại file") }}</h3>
        </div>
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th></th>
                    <th>{{ LANG.t(REQUEST.vs(0) ~ '_types_name', 'Tên loại file') }}</th>
                    <th>{{ LANG.t(REQUEST.vs(0) ~ '_types_extensions',"Phần mở rộng") }}</th>
                    <th>{{ LANG.t('global_status',"Trạng thái") }}</th>
                    <th style="width: 40px">{{ LANG.t('global_edit',"Sửa") }}</th>
                    <th style="width: 40px">{{ LANG.t('global_delete',"Xoá") }}</th>
                </tr>
                {% for type in listTypes %}
                    <tr>
                        <td>
                            <input name="list_file_type_ids[]" class="minimal chk_file_types_item" type="checkbox" value="{{ type.file_types_id }}">
                        </td>
                        <td><b>{{ type.getTitle }}</b></td>
                        <td id="td-{{ type.getId }}">{% if type.getStatus %}<a href="javascript:setStatus({{ type.getId }},'disable')" title="{{ LANG.t('adminmenu_btn_active',"Menu này đang được bật, bấm vào đây để TẮT") }}"><i class="fa fa-2x fa-toggle-on">
                            {% else %}<a href="javascript:setStatus({{ type.getId }},'enable')" title="{{ LANG.t('adminmenu_btn_disable',"Menu này đang tắt, bấm vào đây để BẬT") }}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a></td>
                        <td>
                            <a href="{{ MODULE_URL }}edit/{{ type.getId() }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a>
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
                <div class="input-group">
                    <div class="input-group-addon">
                        <input id="pick_all_file_types" class="minimal" type="checkbox">
                    </div>
                    <div class="input-group-btn">
                        <button name="action_multi_delete" class="btn btn-danger" type="submit" title="{{ LANG.t('setting_button_multi_delete', "Xóa hết các cấu hình đã chọn") }}" value="1"><i class="fa fa-remove"></i></button>
                    </div>
                </div><!-- .input-group -->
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
    {% if edit %}$('input[name=file_types_icon]').val('{{ fileType.file_types_icon }}');{% endif %}
</script>
<script type="text/javascript">
function setStatus(menuId, status) {
    var url = '{{ MODULE_URL }}' + status;
    $.get(url,{ menu_id: menuId})
    .done(function(data) {
        if(data == 'true') {
            var html = '';
            var msg = '';
            if(status=='disable') {
                msg = '{{ LANG.t('adminmenu_disable_success',"Tắt menu thành công") }}';
                html = '<a href="javascript:setStatus('+menuId+',\'enable\')" title="{{ LANG.t('adminmenu_btn_disable',"Menu này đang tắt, bấm vào đây để BẬT") }}"><i class="fa fa-2x fa-toggle-off"></i></a>';
            }
            else {
                msg = '{{ LANG.t('adminmenu_enable_success',"Bật menu thành công") }}';
                html = '<a href="javascript:setStatus('+menuId+',\'disable\')" title="{{ LANG.t('adminmenu_btn_active',"Menu này đang được bất, bấm vào đây để TẮT") }}"><i class="fa fa-2x fa-toggle-on"></i></a>';
            }
            notie.alert(1,msg,3);
            $('#td-'+menuId).html(html);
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
