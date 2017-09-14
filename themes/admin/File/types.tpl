{% extends 'layout.tpl' %}
{% block custom_css %}
<!-- Bootstrap-Iconpicker -->
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-iconpicker/css/bootstrap-iconpicker.min.css"/>
{% endblock %}
{% block header %}{% lang file_type_header = "Loại file" %} {% endblock %}
{% block body %}
<div class="col-md-4">
    {% include 'File/type.form.tpl' %}
</div>

<div class="col-md-8">
    <form id="form_multi_update_type" role="form" action="{{ MODULE_URL }}UpdateMultiTypes" method="post">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang file_type_list = "Danh sách loại file" %}</h3>
        </div>
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th style="width: 20px"><input id="chkAllType" id="pick_all_file_types" class="minimal" type="checkbox"></th>
                    <th style="width: 50px">{% lang global_icon = "Icon" %}</th>
                    <th>{% lang file_type_name = "Tên loại file" %}</th>
                    <th>{% lang file_type_extensions = "Phần mở rộng" %}</th>
                    <th style="width: 100px">{% lang file_thead_type_upload_type = "Quyền upload" %}</th>
                    <th style="width: 100px">{% lang global_status = "Trạng thái" %}</th>
                    <th style="width: 40px">{% lang global_edit = "Sửa" %}</th>
                    <th style="width: 40px">{% lang global_delete = "Xoá" %}</th>
                </tr>
                {% set uploadTypes = constant('VSFileTypeUpload::TYPE') %}
                {% set uploadLabels = constant('VSFileTypeUpload::LABEL') %}
                {% for type in types %}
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
                            <small class="label bg-{{ uploadLabels[type.getUploadType] }}">{{ uploadTypes[type.getUploadType] }}</small>
                        </td>
                        <td><a class="vs-status" data-id="{{ type.getId }}" data-extend="type" data-status={{ type.getStatus?'true':'false' }} href="#" title="{% lang global_btn_status_enable = "Trạng thái đang được bật, bấm vào đây để TẮT" %}"><i class="fa fa-2x fa-toggle-{{ type.getStatus?'on':'off' }}"></i></a></td>
                        <td>
                            <a href="{{ MODULE_URL }}type/{{ type.getId }}" title="{{ type.getName }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a>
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
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{{ LANG.t('global_btn_delete_title', "Xóa hết các mục đã chọn") }}"><i class="fa fa-remove"></i> {{ LANG.t('global_btn_delete', "Xóa") }}</button>
            </div>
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
$vsAdmin.initCheckAll('#form_multi_update_type', '#chkAllType', '.chkType');
$(document).ready(function() {
    $('#file-type-icon').iconpicker('setIcon', '{{ type.getIcon }}');
});
</script>
{% endblock %}
