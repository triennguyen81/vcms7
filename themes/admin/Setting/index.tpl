{% extends 'layout.tpl' %}
{% block custom_css %}

{% endblock custom_css %}
{% block header %}{{ LANG.t('setting_index_header',"Quản lý cấu hình") }} {% endblock %}
{% block body %}
    <div class="row">
        <div class="col-md-4">
            <div class="box box-info">
                <div class="box-header width-border">
                    <h3 class="box-title">
                        {{ LANG.t('setting_group_root_title',"Nhóm cấu hình gốc") }}
                    </h3>
                    <div class="btn-group btn-group-xs pull-right">
                        <a href="{{ MODULE_URL }}add" class="btn btn-info" title="{{ LANG.t(REQUEST.vs(0) ~ '_create', "Thêm mới cấu hình") }}"><i class="fa fa-cog"></i> {{ LANG.t(REQUEST.vs(0) ~ '_create', "Thêm mới cấu hình") }}</a>
                        <button class="btn btn-default" data-widget="collapse"><i class="fa fa-minus"></i></button>
                    </div><!-- .box-tools -->
                </div>
                <div class="box-body no-padding">
                    <table class="table table-hover">
                    {% for group in treeGroup %}
                        <tr id="setting_groups_{{ group.setting_groups_id }}">
                            <td>
                                <a href="{{ MODULE_URL }}group/{{ group.setting_groups_key }}">{{ group.setting_groups_name }}</a>
                            </td>
                            <td>
                                <div class="btn-group btn-group-xs pull-right">
                                    <a href="{{ MODULE_URL }}addGroup/{{ group.setting_groups_id }}" class="btn btn-info" title="{{ LANG.t('global_add',"Thêm mới") }}"><i class="fa fa-plus"></i></a>
                                    <a href="{{ MODULE_URL }}editGroup/{{ group.setting_groups_id }}" class="btn btn-info" title="{{ LANG.t('global_edit',"Sửa") }}"><i class="fa fa-edit"></i></a>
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
    </div><!-- . row -->
{% endblock body %}
{% block custom_js %}
<script type="text/javascript">
$(document).ready(function(){
    $('.quick_update_single').click(function(){
        blockPage();

        var key = $(this).val();
        var value = $('#' + key).val();

        var request = $.ajax({
            url: "{{ MODULE_URL }}UpdateSingle",
            method: "POST",
            data: { key : key, value : value }
        });

        request.done(function(msg) {
            notie.alert(1, msg, 3);
        });

        request.fail(function( jqXHR, textStatus ) {
            notie.alert(3, "Request failed: " + textStatus, 3);
        });

        unBlockPage();
    });

    $('.quick_delete_single').click(function(){
        blockPage();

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

        unBlockPage();
    });
});

function initCheckAll(frm, chkAll, chkItems) {
    var $ChkAll = $(chkAll);
    var $ChkItems = $(frm + ' ' + chkItems);

    $ChkAll.on('ifChecked ifUnchecked', function(event) {
        if (event.type == 'ifChecked') {
            $ChkItems.iCheck('check');
        } else {
            $ChkItems.iCheck('uncheck');
        }
    });
}

{% if firstGroup %}
    {% if firstGroup.list_settings %}
        initCheckAll('#frm_list_setting_{{ firstGroup.setting_groups_key }}', '#pick_all_setting_{{ firstGroup.setting_groups_key }}', '.chk_setting_item');
    {% endif %}

    {% for group in firstGroup.list_groups_lv2 %}
        initCheckAll('#frm_list_setting_{{ group.setting_groups_key }}', '#pick_all_setting_{{ group.setting_groups_key }}', '.chk_setting_item');
    {% endfor %}
{% endif %}
{% if listSetting %}
initCheckAll('#frm_list_setting', '#pick_all_setting', '.chk_setting_item');
{% else %}

{% endif %}
</script>
{% endblock custom_js %}