{% extends 'layout.tpl' %}
{% block custom_css %}
<!-- Bootstrap-Iconpicker -->
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/css/bootstrap-iconpicker.min.css"/>
{% endblock %}
{% block header %}{{ LANG.t('adminmenu_index_header',"Quản lý menu admin") }} {% endblock %}
{% block body %}
    <div class="row">
        <div class="col-md-6">
            <div class="box box-info">
                <div class="box-header with-border">
                    {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
                    {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
                    <h3 class="box-title">{% if not edit %}{{ LANG.t('adminmenu_create',"Tạo Menu mới") }}
                        {% else %}{{ LANG.t('adminmenu_edit',"Chỉnh Sửa Menu: ") }}<b>{{ menudata.admin_menus_title }}</b>{% endif %}
                    </h3>
                </div>
                <div class="box-body">
                    <form action="{{ MODULE_URL }}{% if not edit %}index{% else %}edit{% endif %}" method="post">
                    {% if menudata.admin_menus_id %}<input type="hidden" name="admin_menus_id" value="{{ menudata.admin_menus_id }}" />{% endif %}
                    <div class="form-group">
                        <label>{{ LANG.t('adminmenu_title',"Tiêu đề") }}</label>
                        <input type="text" class="form-control" name="admin_menus_title" value="{{ menudata.admin_menus_title }}" />
                    </div>
                    <div class="form-group">
                        <label>{{ LANG.t('adminmenu_parent',"Menu cha") }}</label>
                        <select class="form-control" name="admin_menus_parent_id">
                            <option value="0">{{ LANG.t('adminmenu_root',"Root") }}</option>
                            {% for key, menu in menus %}
                            <option value="{{ menu.getId }}"{% if menu.getId == menudata.admin_menus_parent_id %} selected{% endif %}>{{ menu.getTitle('- ') }}</option>
                            {% endfor %}
                        </select>
                        <p class="help-block">{{ LANG.t('adminmenu_parent_help',"Chọn menu cha") }}</p>
                    </div>
                    <div class="form-group">
                        <label>{{ LANG.t('adminmenu_path',"Đường dẫn") }}</label>
                        <input type="text" class="form-control" name="admin_menus_path" value="{{ menudata.admin_menus_path }}" />
                        <p class="help-block">{{ LANG.t('adminmenu_path_help',"Nhập vào đường dẫn bắt đầu bằng tên Controller. Ví dụ: Adminmenu/index") }}</p>
                    </div>
                    <div class="form-group">
                        <label>{{ LANG.t('adminmenu_icon',"Biểu tượng") }}</label>
                        <!-- Button tag -->
                        <div id="admin_menus_icon" data-icon="{{ menudata.admin_menus_icon }}" role="iconpicker" data-footer="false" name="admin_menus_icon" data-iconset="fontawesome" data-rows="2" data-cols="12" data-unselected-class="btn-info">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-2"><label>{{ LANG.t('adminmenu_order',"Thứ tự") }}</label>
                        <input type="text" class="form-control" name="admin_menus_order" value="{{ menudata.admin_menus_order }}" /></div>
                        <div class="col-xs-1">&nbsp;</div>
                        <div class="col-xs-4"><label>{{ LANG.t('adminmenu_status',"Trạng thái") }}</label>
                            <div class="checkbox">
                              <input type="checkbox" name="admin_menus_status"{% if menudata.admin_menus_status %} checked{% endif %}> {{ LANG.t('adminmenu_active',"Kích hoạt") }}
                          </div></div>
                    </div>
                </div>
                    <div class="box-footer">
                        <button type="submit" name="submit" class="btn btn-primary">
                            {% if not edit %}{{ LANG.t('adminmenu_add_btn',"Thêm mới") }}
                            {% else %}{{ LANG.t('adminmenu_edit_btn',"Sửa") }}{% endif %}
                        </button>
                        {% if not edit %}<button type="reset" class="btn btn-default pull-right">{{ LANG.t('adminmenu_cancel_btn',"Bỏ qua") }}</button>
                        {% else %}<button type="submit" name="cancel" value="1" class="btn btn-default pull-right">{{ LANG.t('adminmenu_cancel_btn',"Bỏ qua") }}</button>{% endif %}
                    </div>
                </form>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box box-info">
                    <div class="box-header width-border">
                        <i class="fa fa-bars text-light-blue"></i>
                        <h3 class="box-title">{{ LANG.t('adminmenu_current_list',"Danh sách Menu") }}</h3>
                    </div>
                    <div class="box-body table-responsive no-padding">
                        <table class="table table-responsive table-hover table-striped">
                            <tr>
                                <th>{{ LANG.t('adminmenu_title') }}</th>
                                <th>{{ LANG.t('adminmenu_status',"Trạng thái") }}</th>
                                <th style="width: 40px">{{ LANG.t('adminmenu_edit_action',"Sửa") }}</th>
                                <th style="width: 40px">{{ LANG.t('adminmenu_delete_action',"Xoá") }}</th>
                            </tr>
                            {% for menu in menus %}<tr>
                                <td><b>{{ menu.getTitle }}</b></td>
                                <td id="td-{{ menu.getId }}">{% if menu.getStatus %}<a href="javascript:setStatus({{ menu.getId }},'disable')" title="{{ LANG.t('adminmenu_btn_active',"Menu này đang được bật, bấm vào đây để TẮT") }}"><i class="fa fa-2x fa-toggle-on">
                                    {% else %}<a href="javascript:setStatus({{ menu.getId }},'enable')" title="{{ LANG.t('adminmenu_btn_disable',"Menu này đang tắt, bấm vào đây để BẬT") }}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a></td>
                                <td><a href="{{ MODULE_URL }}edit/{{ menu.getId() }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                                <td><a data-objact="delete" data-objname="{{ menu.getTitle }}" data-objid="{{ menu.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                                </tr>
                                {% if menu.hasChild() %}
                                    {% for childmenu in menu.getChildren() %}<tr>
                                        <td><i class="fa fa-angle-double-right">&nbsp;</i> {{ childmenu.getTitle() }}</td>
                                        <td id="td-{{ childmenu.getId }}">{% if childmenu.getStatus %}<a href="javascript:setStatus({{ childmenu.getId }},'disable')" title="{{ LANG.t('adminmenu_btn_active',"Menu này đang được bật, bấm vào đây để TẮT") }}"><i class="fa fa-2x fa-toggle-on">
                                            {% else %}<a href="javascript:setStatus({{ childmenu.getId }},'enable')" title="{{ LANG.t('adminmenu_btn_disable',"Menu này đang tắt, bấm vào đây để BẬT") }}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a></td>
                                        <td><a href="{{ MODULE_URL }}edit/{{ childmenu.getId() }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                                        <td><a data-objact="delete" data-objname="{{ childmenu.getTitle }}" data-objid="{{ childmenu.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa fa-2x fa-close">&nbsp;</i></a></td>
                                    </tr>{% endfor %}
                                {% endif %}
                            {% endfor %}
                        </table>
                    </div>
                </div>
            </div>
        </div>
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
<!-- Bootstrap-Iconpicker Iconset for Font Awesome -->
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/js/iconset/iconset-fontawesome-4.2.0.min.js"></script>
<!-- Bootstrap-Iconpicker -->
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/js/bootstrap-iconpicker.min.js"></script>
<script type="text/javascript">
    $('#admin_menus_icon').on('change',function(e) { $('input[name=admin_menus_icon]').val(e.icon); });
    {% if edit %}$('input[name=admin_menus_icon]').val('{{ menudata.admin_menus_icon }}');{% endif %}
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
