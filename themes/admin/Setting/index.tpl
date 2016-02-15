{% extends 'layout.tpl' %}
{% block custom_css %}

{% endblock custom_css %}
{% block header %}{{ LANG.t('setting_index_header',"Quản lý cấu hình") }} {% endblock %}
{% block body %}
    <div class="row">
        <div class="col-md-6">
            <div class="box box-info collapsed-box">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-plus-circle text-light-blue"></i> {{ LANG.t('setting_create',"Tạo nhanh cấu hình") }}</h3>
                    <div class="box-tools pull-right">
                        <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i></button>
                    </div><!-- .box-tools -->
                </div><!-- .box-header -->
                <div class="box-body">
                The body of the box
                </div><!-- .box-body -->
            </div><!-- .box-info -->
        </div><!-- .col-md-6 -->
    </div><!-- . row -->
    <div class="row">
        <div class="col-md-4">
            <div class="box box-info">
                <form action="{{ MODULE_URL }}{% if not edit %}index{% else %}edit{% endif %}" method="post">
                    <div class="box-header width-border">
                        <h3 class="box-title">
                            {{ LANG.t('setting_group_root_title',"Nhóm cấu hình gốc") }}
                        </h3>
                    </div>
                    <div class="box-body no-padding">                    
                        <table class="table table-hover">
                        {% for group in listGroupLv1 %}
                            <tr id="setting_groups_{{ group.setting_groups_id }}">
                                <td>
                                    <a href="{{ MODULE_URL }}group/{{ group.setting_groups_id }}">{{ group.setting_groups_name }}</a>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-xs pull-right">
                                        <a href="{{ MODULE_URL }}addGroup/{{ group.setting_groups_id }}" class="btn btn-info" title="{{ LANG.t('global_add',"Thêm mới") }}"><i class="fa fa-plus"></i></a>
                                        <a href="{{ MODULE_URL }}editGroup/{{ group.setting_groups_id }}" class="btn btn-info" title="{{ LANG.t('global_edit',"Sửa") }}"><i class="fa fa-edit"></i></a>
                                        <button value="{{ MODULE_URL }}deleteGroup/{{ group.setting_groups_id }}" class="btn btn-danger" type="button" title="{{ LANG.t('global_delete',"Xóa") }}"><i class="fa fa-remove"></i></button>
                                    </div>
                                </td>
                            </tr>
                        {% endfor %}
                        </table>
                    </div>
                </form>
            </div><!-- .box -->
        </div><!-- .col-md-4 -->
        
        {% if listSetting %}
            <form id="frm_list_setting" role="form" action="{{ MODULE_URL }}MultiUpdate" method="post">
            <div class="col-md-8">
                <div class="box box-info">
                    <div class="box-header width-border">
                        <h3 class="box-title">{{ LANG.t('setting_list',"Danh sách cấu hình") }} {{ listGroupLv1[0]['setting_groups_name'] }}</h3>
                        <div class="box-tools pull-right">
                            <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i></button>
                        </div><!-- .box-tools -->
                    </div>
                    <div class="box-body">                        
                        {% for s in listSetting %}
                            <div class="form-group" id="frm_{{ s.settings_key }}">
                                <label for="{{ s.settings_key }}" class="control-label">
                                {{ s.settings_key }}</label>
                                {% if s.settings_description %}<p class="help-block">{{ s.settings_description }}</p>{% endif %}
                                <div class="input-group">
                                    <div class="input-group-addon">
                                        <input name="list_setting[]" class="minimal chk_setting_item" type="checkbox" value="{{ s.settings_key }}">
                                    </div>
                                    {% if s.settings_field_type == 'text' %}
                                        <input id="{{ s.settings_key }}" class="form-control" name="{{ s.settings_key }}" type="text" value="{{ s.settings_value }}">                         
                                    {% endif %}
                                    {% if s.settings_field_type == "yesno" %}
                                        <select id="{{ s.settings_key }}" class="form-control" name="{{ s.settings_key }}">
                                            <option value="1">
                                                {{ LANG.t('global_radio_yes', "Có") }}
                                            </option>
                                            <option value="0">
                                                {{ LANG.t('global_radio_no', "Không") }}
                                            </option>
                                        </select>
                                    {% endif %}
                                    {% if s.settings_field_type == "textarea" %}
                                        <textarea id="{{ s.settings_key }}" class="form-control" name="{{ s.settings_key }}">{{ s.settings_value }}</textarea>
                                    {% endif %}
                                    <div class="input-group-btn">
                                        <button class="btn btn-success quick_update_single" type="button" value="{{ s.settings_key }}" title="{{ LANG.t('setting_quick_update', "Cập nhật nhanh cấu hình này") }}"><i class="fa fa-save"></i></button>
                                        <button class="btn btn-info" type="button" value="{{ s.settings_key }}"><i class="fa fa-edit"></i></button>
                                        <button class="btn btn-danger quick_delete_single" type="button" value="{{ s.settings_key }}" title="{{ LANG.t(THIS.request.vs(0) ~ '_quick_delete', "Xóa nhanh cấu hình này") }}"><i class="fa fa-remove"></i></button>
                                    </div>
                                </div><!-- .input-group -->
                            </div><!-- .form-group -->
                        {% endfor %}                                                    
                    </div><!-- .box-body -->
                    <div class="box-footer">
                        <div class="col-md-8 no-padding">
                            <div class="input-group">
                                <div class="input-group-addon">
                                    <input id="pick_all_setting" class="minimal" type="checkbox" value="{{ s.settings_key }}">
                                </div>
                                <select class="form-control">
                                {% for group in listGroupLv1 %}
                                    <option value="{{ group.setting_groups_id }}">
                                        {{ group.setting_groups_name }}
                                    </option>
                                {% endfor %}
                                </select>
                                <div class="input-group-btn">
                                    <button type="submit" class="btn btn-success" title="{{ LANG.t('setting_button_move_group', "Chuyển nhóm") }}"><i class="fa fa-save"></i></button>
                                    <button class="btn btn-danger" type="button" title="{{ LANG.t('setting_button_multi_delete', "Xóa hết các cấu hình đã chọn") }}"><i class="fa fa-remove"></i></button>
                                </div>
                            </div><!-- .input-group -->
                        </div><!-- .col-md-8 -->
                    </div><!-- .box-footer -->                    
                </div><!-- .box -->
            </div><!-- .col-md-8 -->
            </form>
        {% else %}
            <div class="col-md-8">
                <div class="box box-info">
                    <div class="box-header width-border">
                        <h3 class="box-title">{{ LANG.t('setting_list',"Danh sách cấu hình") }}</h3>
                    </div>
                    <div class="box-body no-padding">                        
                    </div>
                </div>
            </div><!-- .col-md-8 -->
        {% endif %}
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
            alert(msg);
        });

        request.fail(function( jqXHR, textStatus ) {
            alert( "Request failed: " + textStatus );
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
            alert(msg);
            $('#frm_' + key).remove();
        });

        request.fail(function( jqXHR, textStatus ) {
            alert( "Request failed: " + textStatus );
        });

        unBlockPage();
    });

    /*var checkAll = $('#pick_all_setting');
    var checkboxes = $("input[name*='chkId']");
    checkAll.on('ifChecked ifUnchecked', function(event) {
        if (event.type == 'ifChecked') {
            checkboxes.iCheck('check');
        } else {
            checkboxes.iCheck('uncheck');
        }
    });*/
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

{% if listSetting %}
initCheckAll('#frm_list_setting', '#pick_all_setting', '.chk_setting_item');
{% else %}

{% endif %}
</script>
{% endblock custom_js %}