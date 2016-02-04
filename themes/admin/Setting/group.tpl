{% extends 'layout.tpl' %}
{% block custom_css %}

{% endblock custom_css %}
{% block breadcrumb %}
	<li>
		<a href="{{ BASE_ADMIN }}" title="{{ LANG.t('global_home', 'Home') }}">
			<i class="fa fa-dashboard"></i> {{ LANG.t('global_home', 'Home') }}
		</a>
	</li>
	<li>
		<a href="{{ MODULE_URL }}" title="{{ LANG.t('setting_index_header',"Quản lý cấu hình") }}">
			{{ LANG.t('setting_index_header',"Quản lý cấu hình") }}
		</a>
	</li>
	<li class="active">
		{{ group.setting_groups_id ? LANG.t('global_edit', 'Sửa') : LANG.t('global_add', 'Thêm') }} nhóm cấu hình
	</li>
{% endblock breadcrumb %}
{% block header %}{{ LANG.t('setting_index_header',"Quản lý cấu hình") }} {% endblock %}
{% block body %}
<div class="row">
	<form role="form" action="{{ MODULE_URL }}SaveGroup{{ group.setting_groups_id ? '/' ~ group.setting_groups_id }}" method="post">
	    <div class="col-md-12">
	        <div class="box box-info">
	            <div class="box-header with-border">
	                <h3 class="box-title">
	                	{% if group.setting_groups_id %}	                		
	                		<i class="fa fa-edit text-light-blue"></i> {{ LANG.t('setting_group_edit',"Sửa nhóm cấu hình") }}		
	                	{% else %}
	                		<i class="fa fa-plus-circle text-light-blue"></i> {{ LANG.t('setting_group_create',"Thêm mới nhóm cấu hình") }}                		
	                	{% endif %}
	                </h3>
	            </div><!-- .box-header -->            
	            <div class="box-body">                    
	                <div class="form-group">
	                    <label for="setting_group_key">{{ LANG.t('setting_group_key',"Khóa") }} <small class="label bg-red">{{ LANG.t('global_required', 'Bắt buộc') }}</small></label>
	                    <input name="setting_groups_key" class="form-control" id="setting_group_key" type="text" placeholder="{{ LANG.t('setting_group_key_placeholder',"Nhập khóa đại diện cho nhóm") }}" value="{{ group.setting_groups_key }}">
	                </div>
	                <div class="form-group">
	                    <label for="setting_group_name">{{ LANG.t('setting_group_name',"Tên nhóm") }} <small class="label bg-red">{{ LANG.t('global_required', 'Bắt buộc') }}</small></label>
	                    <input name="setting_groups_name" class="form-control" id="setting_group_name" type="text" placeholder="{{ LANG.t('setting_group_name_placeholder',"Nhập tên nhóm") }}" value="{{ group.setting_groups_name }}">
	                </div>
	                <div class="form-group">
	                    <label for="setting_group_parent">{{ LANG.t('setting_group_parent',"Nhóm cha") }}</label>
	                    <select name="setting_groups_parent_id" class="form-control" id="setting_group_parent">
	                        <optgroup label="{{ LANG.t('setting_group_parent_placeholder',"Chọn nhóm cha") }}">
	                            <option value="0">-- {{ LANG.t('setting_group_root',"Nhóm gốc") }} --</option>
	                            {% for g in listGroupLv1 %}
	                                <option value="{{ g.setting_groups_id }}"{% if group.setting_groups_parent_id == g.setting_groups_id or addGroupId == g.setting_groups_id %} selected="selected"{% endif %}>
	                                    {{ g.setting_groups_name }}
	                                </option>
	                            {% endfor %}
	                        </optgroup>
	                    </select>
	                </div>                    
	            </div><!-- .box-body -->
	            <div class="box-footer">
	                <button class="btn btn-primary" type="submit"><i class="fa fa-save"></i> {{ LANG.t('global_button_save', 'Lưu') }}</button>
	            </div><!-- .box-footer -->            
	        </div><!-- .box-info -->
	    </div><!-- .col-md-12 -->
    </form>
</div><!-- .row -->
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