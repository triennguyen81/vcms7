{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">
    .group_link{
        display: block;
    }
</style>
{% endblock custom_css %}
{% block header %}{{ LANG.t('setting_index_header',"Quản lý cấu hình") }} {% endblock %}
{% block body %}
<div class="col-md-4">
    <div class="box box-info">
        <div class="box-header width-border">
            <h3 class="box-title">
                {{ LANG.t('setting_group_root_title',"Nhóm cấu hình") }}
            </h3>
            <div class="btn-group btn-group-xs pull-right">
                <a href="{{ MODULE_URL }}add" class="btn btn-info" title="{{ LANG.t(REQUEST.vs(0) ~ '_create', "Thêm mới cấu hình") }}"><i class="fa fa-plus"></i></a>
                <a href="{{ MODULE_URL }}export" class="btn btn-info" title="{% lang noedit setting_export_all = 'Xuất dữ liệu toàn bộ cấu hình' %}"><i class="fa fa-upload"></i></a>
                <button class="btn btn-default" data-widget="collapse"><i class="fa fa-minus"></i></button>
            </div><!-- .box-tools -->
        </div>
        <div class="box-body no-padding">
            <table class="table table-hover">
            {% for group in treeGroup %}
                <tr id="setting_groups_{{ group.setting_groups_id }}">
                    <td>
                        <a href="{{ MODULE_URL }}group/{{ group.setting_groups_key }}" title="{{ group.setting_groups_name }}" class="group_link">
                            {{ group.setting_groups_name }}
                        </a>
                    </td>
                    <td style="width: 85px">
                        <div class="btn-group btn-group-xs pull-right">
                            <a href="{{ MODULE_URL }}addGroup/{{ group.setting_groups_id }}" class="btn btn-info" title="{% lang global_btn_add = 'Thêm mới' %}"><i class="fa fa-plus"></i></a>
                            <a href="{{ MODULE_URL }}editGroup/{{ group.setting_groups_id }}" class="btn btn-info" title="{% lang global_btn_edit = 'Sửa' %}"><i class="fa fa-edit"></i></a>
                            <a href="{{ MODULE_URL }}deleteGroup/{{ group.setting_groups_id }}" class="btn btn-danger" title="{{ LANG.t('global_delete',"Xóa") }}"><i class="fa fa-remove"></i></a>
                        </div>
                    </td>
                </tr>
            {% endfor %}
            </table>
        </div>
    </div><!-- .box -->
</div><!-- .col-md-4 -->

<div class="col-md-8">
{% if firstGroup %}
    {% set group = firstGroup %}

    {% if group.list_settings %}
        {% include 'Setting/form_multi_update.tpl' %}
    {% endif %}

    {% for group in firstGroup.list_groups_lv2 %}
        {% include 'Setting/form_multi_update.tpl' %}
    {% endfor %}
{% endif %}
</div><!-- .col-md-8 -->
{% endblock body %}
{% block custom_js %}
<script>
$(document).ready(function(){
    $('.quick_update_single').click(function(){
        $vsAdmin.blockPage();

        var key = $(this).val();
        var value = $('#' + key).val();

        var request = $.ajax({
            url: "{{ MODULE_URL }}UpdateSingle",
            method: "POST",
            data: { key : key, value : value }
        });

        request.done(function(data) {
            // data = JSON.parse(data);

            if (data['result']) {
                notie.alert(1, data['msg'], 3);
            } else {
                notie.alert(3, data['msg'], 3);
            }
        });

        request.fail(function( jqXHR, textStatus ) {
            notie.alert(3, "Request failed: " + textStatus, 3);
        });

        $vsAdmin.unblockPage();
    });

    $('.quick_delete_single').click(function(){
        $vsAdmin.blockPage();

        var key = $(this).val();

        var request = $.ajax({
            url: "{{ MODULE_URL }}DeleteSingle",
            method: "POST",
            data: { key : key}
        });

        request.done(function(msg) {
            notie.alert(1, msg, 3);
            $('#frm_' + key).remove();
        });

        request.fail(function( jqXHR, textStatus ) {
            notie.alert(3, "Request failed: " + textStatus, 3);
        });

        $vsAdmin.unblockPage();
    });
});

{% if firstGroup %}
    {% if firstGroup.list_settings %}
        $vsAdmin.initCheckAll('#frm_list_setting_{{ firstGroup.setting_groups_key }}', '#pick_all_setting_{{ firstGroup.setting_groups_key }}', '.chk_setting_item');
    {% endif %}

    {% for group in firstGroup.list_groups_lv2 %}
        $vsAdmin.initCheckAll('#frm_list_setting_{{ group.setting_groups_key }}', '#pick_all_setting_{{ group.setting_groups_key }}', '.chk_setting_item');
    {% endfor %}
{% endif %}
{% if listSetting %}
$vsAdmin.initCheckAll('#frm_list_setting', '#pick_all_setting', '.chk_setting_item');
{% else %}

{% endif %}
</script>
{% endblock custom_js %}
