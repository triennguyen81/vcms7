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
                <label>{{ LANG.t(REQUEST.vs(0) ~ '_type_name',"Tên loại file") }} <small class="label bg-red">{{ LANG.t('global_required', 'Bắt buộc') }}</small></label>
                <input type="text" class="form-control" name="file_types_name" value="{{ fileType.getName }}" />
            </div>
            <div class="form-group">
                <label>{{ LANG.t(REQUEST.vs(0) ~ '_types_extension',"Phần mở rộng của file") }} <small class="label bg-red">{{ LANG.t('global_required', 'Bắt buộc') }}</small></label>
                <input type="text" class="form-control" name="file_types_extension" value="{{ fileType.getExtension }}" />
                <p class="help-block">{{ LANG.t(REQUEST.vs(0) ~ '_types_extension_help',"Chỉ chấp nhận các ký tự chữ và số") }}</p>
            </div>
            <div class="form-group">
                <label>{{ LANG.t(REQUEST.vs(0) ~ '_types_mime_type',"Mime type") }} <small class="label bg-red">{{ LANG.t('global_required', 'Bắt buộc') }}</small></label>
                <input type="text" class="form-control" name="file_types_mime_type" value="{{ fileType.getMimeType }}" />
            </div>
            <div class="form-group">
                <label>{{ LANG.t(REQUEST.vs(0) ~ '_types_icon',"Biểu tượng") }}</label>
                <div class="button"><button id="file_types_icon" class="btn btn-info" role="iconpicker" data-icon="" name="file_types_icon" data-iconset="fontawesome" data-unselected-class="btn-info" data-cols="10"></button>
                </div>
            </div>
            <div class="form-group">
                <label>{{ LANG.t(REQUEST.vs(0) ~ '_types_order',"Thứ tự") }}</label>
                <input type="text" class="form-control" name="file_types_order" value="{{ fileType.getOrder }}" />
            </div>
            <div class="form-group">
                <label>{{ LANG.t(REQUEST.vs(0) ~ '_types_status',"Trạng thái") }}</label>
                <div class="radio">
                    <label class="no-padding">
                        <input class="minimal" type="radio" name="file_types_status" value="1"{{ fileType.getStatus or fileType.getStatus is not defined ? 'checked="checked"' }} /> {{ LANG.t('global_enable',"Kích hoạt") }}
                    </label>
                </div>
                <div class="radio">
                    <label class="no-padding">
                        <input class="minimal" type="radio" name="file_types_status" value="0"{{ fileType.getStatus is defined and fileType.getStatus == 0 ? 'checked="checked"' }} /> {{ LANG.t('global_disable',"Vô hiệu hóa") }}
                    </label>
                </div>
            </div>
        </div>
        <div class="box-footer">
            <button type="submit" name="submit" class="btn btn-primary">
                {% if not fileType.getId %}{{ LANG.t('global_add',"Thêm mới") }}
                {% else %}{{ LANG.t('global_edit',"Sửa") }}{% endif %}
            </button>
            {% if not fileType.getId %}<button type="reset" class="btn btn-default pull-right">{{ LANG.t('global_reset_button',"Nhập lại") }}</button>
            {% else %}<a href="{{ MODULE_URL }}types" class="btn btn-default pull-right" title="{{ LANG.t('global_cancel_button',"Bỏ qua") }}">{{ LANG.t('global_cancel_button',"Bỏ qua") }}</a>{% endif %}
        </div>
    </div>
    </form>
</div>

<div class="col-md-8">
    <form id="form_multi_update_type" role="form" action="{{ MODULE_URL }}UpdateMultiTypes" method="post">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{{ LANG.t(REQUEST.vs(0) ~ '_types_list',"Danh sách loại file") }}</h3>
        </div>
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th style="width: 20px"><input id="chkAllType" id="pick_all_file_types" class="minimal" type="checkbox"></th>
                    <th style="width: 50px">{% lang global_icon = "Icon" %}</th>
                    <th>{{ LANG.t(REQUEST.vs(0) ~ '_types_name', 'Tên loại file') }}</th>
                    <th>{{ LANG.t(REQUEST.vs(0) ~ '_types_extensions',"Phần mở rộng") }}</th>
                    <th style="width: 100px">{% lang global_order = "Thứ tự" %}</th>
                    <th style="width: 100px">{% lang global_status = "Trạng thái" %}</th>
                    <th style="width: 40px">{% lang global_edit = "Sửa" %}</th>
                    <th style="width: 40px">{% lang global_delete = "Xoá" %}</th>
                </tr>
                {% for type in listTypes %}
                    <tr>
                        <td>
                            <input name="chkId[]" class="minimal chkType" type="checkbox" value="{{ type.getId }}">
                        </td>
                        <td>
                            <a href="{{ MODULE_URL }}types/{{ type.getId }}" title="{{ type.getName }}" title="{{ type.getName }}">
                                <i class="fa fa-2x {{ type.getIcon }}"></i>
                            </a>
                        </td>
                        <td>
                            <a href="{{ MODULE_URL }}types/{{ type.getId }}" title="{{ type.getName }}" title="{{ type.getName }}">
                                {{ type.getName }}
                            </a>
                        </td>
                        <td>
                            <a href="{{ MODULE_URL }}types/{{ type.getId }}" title="{{ type.getName }}" title="{{ type.getName }}">
                                {{ type.getExtension }}
                            </a>
                        </td>
                        <td>
                            <input name="chkOrder[]" type="text" class="form-control" value="{{ type.getOrder }}" />
                            <input name="hdId[]" type="hidden" class="form-control" value="{{ type.getId }}" />
                        </td>
                        <td id="td-{{ type.getId }}">{% if type.getStatus %}<a href="javascript:setStatus({{ type.getId }},'disable')" title="{{ LANG.t(REQUEST.vs(0) ~ '_types_btn_active',"Loại file này đang được kích hoạt, bấm vào đây để TẮT") }}"><i class="fa fa-2x fa-toggle-on">
                            {% else %}<a href="javascript:setStatus({{ type.getId }},'enable')" title="{{ LANG.t(REQUEST.vs(0) ~ '_types_btn_disable',"Loại file này đang bị vô hiệu hóa, bấm vào đây để BẬT") }}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a>
                        </td>
                        <td>
                            <a href="{{ MODULE_URL }}types/{{ type.getId }}" title="{{ type.getName }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a>
                        </td>
                        <td>
                            <a data-objact="delete" data-objname="{{ type.getName }}" data-objid="{{ type.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a>
                        </td>
                    </tr>
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            <div class="btn-group">
                <button name="action_multi_change_order" class="btn btn-info" type="submit" value="1" title="{{ LANG.t('global_button_order_title', "Cập nhật thứ tự") }}"><i class="fa fa-sort-numeric-asc"></i> {{ LANG.t('global_button_order', "Sắp xếp") }}</button>
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{{ LANG.t('global_button_delete_title', "Xóa hết các mục đã chọn") }}"><i class="fa fa-remove"></i> {{ LANG.t('global_button_delete', "Xóa") }}</button>
            </div>
        </div><!-- .box-footer -->
    </div><!-- .box -->
    </form>
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/confirm.tpl' %}
<!-- Bootstrap-Iconpicker Iconset for Font Awesome -->
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/js/iconset/iconset-fontawesome-4.2.0.min.js"></script>
<!-- Bootstrap-Iconpicker -->
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/js/bootstrap-iconpicker.min.js"></script>
<script type="text/javascript">
initCheckAll('#form_multi_update_type', '#chkAllType', '.chkType');

$(document).ready(function() {
    $('#file_types_icon').iconpicker('setIcon', '{{ fileType.getIcon }}');
});
</script>
{% endblock %}
