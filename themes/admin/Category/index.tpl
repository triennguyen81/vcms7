{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block header %}{{ LANG.t('categories_header',"Quản lý Danh mục") }}{% endblock %}
{% block body %}
<div class="col-md-6">
    <!-- Default box -->
    <div class="box">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not edit %}{{ LANG.t('categories_create_title',"Tạo Danh mục mới") }}
                {% else %}{{ LANG.t('categories_edit_title',"Chỉnh sửa Danh mục: ") }} <b>{{ data.categories_title }}</b>{% endif %}
            </h3>
        </div>
        <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}{% if not edit %}index{%else%}edit{% endif %}" method="post">
            <div class="box-body">
                <div class="form-group">
                    <label for="categories_title">{{ LANG.t('categories_title','Tiêu đề') }} <small class="label bg-red">{{ LANG.t('categories_required', 'Bắt buộc') }}</small></label>
                    <input type="text" class="form-control" id="categories_title" name="categories_title" placeholder="" value="{{ data.categories_title }}">
                </div>
                <div class="form-group">
                    <label>{{ LANG.t('categories_parent',"Danh mục cha") }} <small class="label bg-red">{{ LANG.t('categories_required', 'Bắt buộc') }}</small></label>
                    <select class="form-control select2" id="categories_parent_id" name="categories_parent_id">
                        {% for key, row in list %}
                        <option value="{{ row.getId }}"{% if row.getId == data.categories_parent_id %} selected{% endif %}>{{ row.getCategoryTitle(levels[key]) }}</option>
                        {% endfor %}
                    </select>
                    <p class="help-block">{{ LANG.t('categories_parent_help',"Chọn menu cha") }}</p>
                </div>
                <div class="form-group">
                    <label for="categories_key">{{ LANG.t('categories_key','Khóa') }}</label>
                    <input type="text" class="form-control" id="categories_key" name="categories_key" placeholder="" value="{{ data.categories_key }}"/>
                </div>
                <div class="form-group">
                    <label for="categories_object_type">{{ LANG.t('categories_object_type','Loại đối tượng') }}</label>
                    <input type="text" class="form-control" id="categories_object_type" name="categories_object_type" placeholder="" value="{{ data.categories_object_type }}"/>
                </div>
                <div class="form-group">
                    <label for="categories_item_id">{{ LANG.t('categories_item_id','Id đối tượng') }}</label>
                    <input type="text" class="form-control" id="categories_item_id" name="categories_item_id" placeholder=""/>
                </div>
                <div class="form-group">
                    <label for="categories_display_level">{{ LANG.t('categories_display_level','Cấp hiển thị') }}</label>
                    <input type="text" class="form-control" id="categories_display_level" name="categories_display_level" placeholder="" value="{{ data.categories_display_level }}"/>
                </div>
                <div class="form-group">
                    <label for="categories_url">{{ LANG.t('categories_url','Link') }}</label>
                    <input type="text" class="form-control" id="categories_url" name="categories_url" placeholder="" value="{{ data.categories_url }}"/>
                </div>
                <div class="form-group">
                    <label for="categories_target">{{ LANG.t('categories_target','Cách mở') }}</label>
                    <select class="form-control select2" id="categories_target" name="categories_target">
                        <option value="2" {% if data.categories_target == 2 %} selected{% endif %}>{{ LANG.t('categories_self','Cùng trang') }}</option>
                        <option value="1" {% if data.categories_target == 1 %} selected{% endif %}>{{ LANG.t('categories_blank','Trang mới') }}</option>
                    </select>
                </div>
                <div class="row">
                    <div class="col-xs-4"><label>{{ LANG.t('categories_status','Trạng thái') }}</label>
                        <div class="checkbox">
                            <input type="hidden" name="categories_status" value="0">
                            <input type="checkbox" id="categories_status" name="categories_status" class="minimal" value="1" {% if not data or data.categories_status %} checked {% endif %}> {{ LANG.t('categories_active',"Kích hoạt") }}
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.box-body -->
            {% if data.categories_id %}<input type="hidden" id="categories_id" name="categories_id" value="{{ data.categories_id }}" />{% endif %}
            <div class="box-footer">
                <button type="submit" class="btn btn-primary">{{ LANG.t('categories_save','Lưu') }}</button>
                <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL }}'">{{ LANG.t('categories_cancel',"Bỏ qua") }}</button>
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
            <h3 class="box-title">{{ LANG.t('categories_list',"Danh sách Danh mục") }}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th>ID</th>
                    <th>{{ LANG.t('categories_title',"Tiêu đề") }}</th>
                    <th style="width: 80px">{{ LANG.t('categories_status',"Trạng thái") }}</th>
                    <th style="width: 40px">{{ LANG.t('categories_edit',"Sửa") }}</th>
                    <th style="width: 40px">{{ LANG.t('categories_delete',"Xoá") }}</th>
                </tr>
                {% for key, row in list %}
                    {% if row.getTitle == 'Root' %}
                    <tr>
                        <td>{{ row.getId }}</td>
                        <td>{{ row.getCategoryTitle(levels[key]) }}</td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    {% else %}
                    <tr>
                        <td>{{ row.getId }}</td>
                        <td>{{ row.getCategoryTitle(levels[key]) }}</td>
                        <td id="td-{{ row.getId }}">{% if row.getStatus %}<a href="javascript:setStatus({{ row.getId }},'disable')" title="{{ LANG.t('categories_btn_active',"Danh mục này đang được bật, bấm vào đây để TẮT") }}"><i class="fa fa-2x fa-toggle-on">
                        {% else %}<a href="javascript:setStatus({{ row.getId }},'enable')" title="{{ LANG.t('categories_btn_disable',"Danh mục này đang tắt, bấm vào đây để BẬT") }}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a></td>
                        <td><a href="{{ MODULE_URL }}edit/{{ row.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                        <td><a href="javascript:confirmDelete('{{ LANG.t('categories_confirm_delete',"Bạn có thật sự muốn xóa?") }}', '{{ MODULE_URL }}delete/{{ row.getId }}')"><i class="text-red fa fa-2x fa-close">&nbsp;</i></a></td>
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
                categories_title: {
                    required: true
                },
                categories_parent_id: {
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
                msg = '{{ LANG.t('categories_disable_success',"Tắt menu thành công") }}';
                html = '<a href="javascript:setStatus('+id+',\'enable\')" title="{{ LANG.t('categories_btn_disable',"Danh mục này đang tắt, bấm vào đây để BẬT") }}"><i class="fa fa-2x fa-toggle-off"></i></a>';
            }
            else {
                msg = '{{ LANG.t('categories_enable_success',"Bật menu thành công") }}';
                html = '<a href="javascript:setStatus('+id+',\'disable\')" title="{{ LANG.t('categories_btn_active',"Danh mục này đang được bật, bấm vào đây để TẮT") }}"><i class="fa fa-2x fa-toggle-on"></i></a>';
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