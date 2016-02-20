{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block header %}{{ LANG.t('menus_header',"Quản lý Menu") }}{% endblock %}
{% block body %}
<div class="col-md-6">
    <!-- Default box -->
    <div class="box">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not edit %}{{ LANG.t('menus_create_title',"Tạo Menu mới") }}
                {% else %}{{ LANG.t('menus_edit_title',"Chỉnh sửa Menu: ") }} <b>{{ data.menus_title }}</b>{% endif %}
            </h3>
        </div>
        <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}{% if not edit %}index{%else%}edit{% endif %}" method="post">
            <div class="box-body">
                <div class="form-group">
                    <label for="menus_title">{{ LANG.t('menus_title','Tiêu đề') }} <small class="label bg-red">{{ LANG.t('menus_required', 'Bắt buộc') }}</small></label>
                    <input type="text" class="form-control" id="menus_title" name="menus_title" placeholder="" value="{{ data.menus_title }}">
                </div>
                <div class="form-group">
                    <label>{{ LANG.t('menus_parent',"Menu cha") }} <small class="label bg-red">{{ LANG.t('menus_required', 'Bắt buộc') }}</small></label>
                    <select class="form-control select2" id="menus_parent_id" name="menus_parent_id">
                        {% for key, row in list %}
                        <option value="{{ row.getId }}"{% if row.getId == data.menus_parent_id %} selected{% endif %}>{{ row.getMenuTitle(levels[key]) }}</option>
                        {% endfor %}
                    </select>
                    <p class="help-block">{{ LANG.t('menus_parent_help',"Chọn menu cha") }}</p>
                </div>
                <div class="form-group">
                    <label for="menus_key">{{ LANG.t('menus_key','Khóa') }}</label>
                    <input type="text" class="form-control" id="menus_key" name="menus_key" placeholder="" value="{{ data.menus_key }}"/>
                </div>
                <div class="form-group">
                    <label for="menus_object_type">{{ LANG.t('menus_object_type','Loại đối tượng') }}</label>
                    <input type="text" class="form-control" id="menus_object_type" name="menus_object_type" placeholder="" value="{{ data.menus_object_type }}"/>
                </div>
                <div class="form-group">
                    <label for="menus_item_id">{{ LANG.t('menus_item_id','Id đối tượng') }}</label>
                    <input type="text" class="form-control" id="menus_item_id" name="menus_item_id" placeholder=""/>
                </div>
                <div class="form-group">
                    <label for="menus_display_level">{{ LANG.t('menus_display_level','Cấp hiển thị') }}</label>
                    <input type="text" class="form-control" id="menus_display_level" name="menus_display_level" placeholder="" value="{{ data.menus_display_level }}"/>
                </div>
                <div class="form-group">
                    <label for="menus_url">{{ LANG.t('menus_url','Link') }}</label>
                    <input type="text" class="form-control" id="menus_url" name="menus_url" placeholder="" value="{{ data.menus_url }}"/>
                </div>
                <div class="form-group">
                    <label for="menus_target">{{ LANG.t('menus_target','Cách mở') }}</label>
                    <select class="form-control select2" id="menus_target" name="menus_target">
                        <option value="2" {% if data.menus_target == 2 %} selected{% endif %}>{{ LANG.t('menus_self','Cùng trang') }}</option>
                        <option value="1" {% if data.menus_target == 1 %} selected{% endif %}>{{ LANG.t('menus_blank','Trang mới') }}</option>
                    </select>
                </div>
                <div class="row">
                    <div class="col-xs-4"><label>{{ LANG.t('menus_status','Trạng thái') }}</label>
                        <div class="checkbox">
                            <input type="hidden" name="menus_status" value="0">
                            <input type="checkbox" id="menus_status" name="menus_status" class="minimal" value="1" {% if not data or data.menus_status %} checked {% endif %}> {{ LANG.t('menus_active',"Kích hoạt") }}
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.box-body -->
            {% if data.menus_id %}<input type="hidden" id="menus_id" name="menus_id" value="{{ data.menus_id }}" />{% endif %}
            <div class="box-footer">
                <button type="submit" class="btn btn-primary">{{ LANG.t('menus_save','Lưu') }}</button>
                <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL }}'">{{ LANG.t('menus_cancel',"Bỏ qua") }}</button>
            </div>
            <!-- /.box-footer-->
        </form>
    </div>
    <!-- /.box -->
</div>
<div class="col-md-6">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{{ LANG.t('menus_list',"Danh sách Menu") }}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th>ID</th>
                    <th>{{ LANG.t('menus_title',"Tiêu đề") }}</th>
                    <th style="width: 80px">{{ LANG.t('menus_status',"Trạng thái") }}</th>
                    <th style="width: 40px">{{ LANG.t('menus_edit',"Sửa") }}</th>
                    <th style="width: 40px">{{ LANG.t('menus_delete',"Xoá") }}</th>
                </tr>
                {% for key, row in list %}
                    {% if row.getTitle == 'Root' %}
                    <tr>
                        <td>{{ row.getId }}</td>
                        <td>{{ row.getMenuTitle(levels[key]) }}</td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    {% else %}
                    <tr>
                        <td>{{ row.getId }}</td>
                        <td>{{ row.getMenuTitle(levels[key]) }}</td>
                        <td id="td-{{ row.getId }}">{% if row.getStatus %}<a href="javascript:setStatus({{ row.getId }},'disable')" title="{{ LANG.t('menus_btn_active',"Menu này đang được bật, bấm vào đây để TẮT") }}"><i class="fa fa-2x fa-toggle-on">
                        {% else %}<a href="javascript:setStatus({{ row.getId }},'enable')" title="{{ LANG.t('menus_btn_disable',"Menu này đang tắt, bấm vào đây để BẬT") }}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a></td>
                        <td><a href="{{ MODULE_URL }}edit/{{ row.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                        <td><a href="javascript:confirmDelete('{{ LANG.t('menus_confirm_delete',"Bạn có thật sự muốn xóa?") }}', '{{ MODULE_URL }}delete/{{ row.getId }}')"><i class="text-red fa fa-2x fa-close">&nbsp;</i></a></td>
                    </tr>
                    {% endif %}
                {% endfor %}
            </table>
        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
    </div>
{% endblock %}
{% block custom_js %}
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        $("#frm").validate({
            rules: {
                menus_title: {
                    required: true
                },
                menus_parent_id: {
                    required: true
                }
            }
        });
    });
});
function setStatus(id, status) {
    var url = '{{ MODULE_URL }}' + status;
    $.get(url,{ id: id})
    .done(function(data) {
        if(data == 'true') {
            var html = '';
            var msg = '';
            if(status=='disable') {
                msg = '{{ LANG.t('menus_disable_success',"Tắt menu thành công") }}';
                html = '<a href="javascript:setStatus('+id+',\'enable\')" title="{{ LANG.t('menus_btn_disable',"Menu này đang tắt, bấm vào đây để BẬT") }}"><i class="fa fa-2x fa-toggle-off"></i></a>';
            }
            else {
                msg = '{{ LANG.t('menus_enable_success',"Bật menu thành công") }}';
                html = '<a href="javascript:setStatus('+id+',\'disable\')" title="{{ LANG.t('menus_btn_active',"Menu này đang được bật, bấm vào đây để TẮT") }}"><i class="fa fa-2x fa-toggle-on"></i></a>';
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
{% endblock custom_js %}