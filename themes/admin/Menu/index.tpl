{% extends 'layout.tpl' %}
{% block custom_css %}
<style>
.check-list {
    list-style: none;
    padding: 0;
}
</style>
{% endblock %}
{% block header %}{{ LANG.t('menu_header',"Quản lý Menu") }}{% endblock %}
{% block body %}
{% if ADMIN.hasPermission('menu/index') %}
<div class="col-md-6">
    <div class="nav-tabs-custom">
        <ul class="nav nav-tabs">
            <li class="active"><a href="#tab_1" data-toggle="tab">{{ LANG.t('menu_choose_menu',"Chọn menu để chỉnh sửa") }}</a></li>
            <li><a href="#tab_2" data-toggle="tab">{{ LANG.t('menu_or_create_new',"Hoặc tạo menu mới") }}</a></li>
        </ul>
        <div class="tab-content">
            <div class="tab-pane active" id="tab_1">
                <div class="row">
                    <form id="frmch" name="frmch" role="form" action="{{ MODULE_URL }}choose" method="post">
                    <div class="col-sm-8">
                        <select class="form-control" name="menus_id">
                        {% for menu in menus %}
                            <option value="{{ menu.getId }}"{% if menu.getId == chosenid %} selected{% endif %}>{{ menu.getTitle }}</option>
                        {% endfor %}
                        </select>
                    </div>
                    <div class="col-sm-4">
                        <button type="submit" class="btn btn-primary">{{ LANG.t('menu_btn_choose','Chọn') }}</button>
                    </div>
                    </form>
                </div>
            </div>
            <div class="tab-pane" id="tab_2">
                <div class="row">
                    <div class="form-group">
                        <form id="frmam" name="frmam" role="form" class="form-horizontal" action="{{ MODULE_URL }}add" method="post">
                        <label class="col-sm-2 control-label" for="c_menus_title">{{ LANG.t('menu_title',"Tiêu đề") }}</label>
                        <div class="col-sm-3">
                            <input class="form-control" type="text" id="c_menus_title" name="menus_title" />
                        </div>
                        <label class="col-sm-2 control-label" for="c_menus_title">{{ LANG.t('menu_key',"Khoá") }}</label>
                        <div class="col-sm-3">
                            <input class="form-control" type="text" id="c_menus_key" name="menus_key" />
                        </div>
                        <div class="col-sm-2">
                            <button type="submit" class="btn btn-primary">{{ LANG.t('menu_btn_add','Thêm') }}</button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Default box -->
    <div class="box">
        <div class="box-header with-border">
            <i class="fa fa-plus-circle text-light-blue"></i>
            <h3 class="box-title">
                {{ LANG.t('menu_create_title',"Thêm Vào Menu") }}
            </h3>
        </div>
        <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}{% if not edit %}index{%else%}edit{% endif %}" method="post">
            <div class="box-body">
                <div class="box-group" id="accordion">
                    <div class="panel box box-primary">
                        <div class="box-header with-border">
                            <h4 class="box-title">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
                                {{ LANG.t('menu_article_list',"Bài viết") }}
                                </a>
                            </h4>
                        </div>
                        <div id="collapseOne" class="panel-collapse collapse in">
                            <div class="box-body">
                                <ul class="check-list">
                                {% for row in recentarticles %}
                                <li><input type="checkbox" class="minimal" /> {{ row.getTitle }}</li>
                                {% endfor %}
                                </ul>
                            </div>
                            <div class="box-footer">
                                <button class="btn btn-primary pull-right">{{ LANG.t('menu_btn_add',"Thêm") }}</button>
                            </div>
                        </div>
                    </div>
                    <div class="panel box box-danger">
                        <div class="box-header with-border">
                            <h4 class="box-title">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">
                                    {{ LANG.t('menu_category_list',"Danh mục") }}
                                </a>
                            </h4>
                        </div>
                        <div id="collapseTwo" class="panel-collapse collapse">
                            <div class="box-body">
                                <select class="form-control">
                                    {% for row in modulecategories %}
                                    <option value="{{ row.getId }}">{{ row.getTitle }}</option>
                                    {% endfor %}
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="panel box box-success">
                        <div class="box-header with-border">
                            <h4 class="box-title">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseThree">
                                    {{ LANG.t('menu_custom_link',"Liên kết tuỳ chỉnh") }}
                                </a>
                            </h4>
                        </div>
                        <div id="collapseThree" class="panel-collapse collapse">
                            <div class="box-body">
                                Form liên kết tuỳ chỉnh
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="menus_title">{{ LANG.t('menu_title','Tiêu đề') }} <small class="label bg-red">{{ LANG.t('menu_required', 'Bắt buộc') }}</small></label>
                    <input type="text" class="form-control" id="menus_title" name="menus_title" placeholder="" value="{{ data.getTitle }}">
                </div>
                <div class="form-group">
                    <label>{{ LANG.t('menu_parent_id',"Menu cha") }} <small class="label bg-red">{{ LANG.t('menu_required', 'Bắt buộc') }}</small></label>
                    <select class="form-control select2" id="menus_parent_id" name="menus_parent_id">
                        {% for key, row in list %}
                        <option value="{{ row.getId }}"{% if row.getId == data.getParentId %} selected{% endif %}>{{ row.getMenuTitle(levels[key]-1) }}</option>
                        {% endfor %}
                    </select>
                </div>
                <div class="form-group">
                    <label for="menus_key">{{ LANG.t('menu_key','Khóa') }}</label>
                    <input type="text" class="form-control" id="menus_key" name="menus_key" placeholder="" value="{{ data.getKey }}"/>
                </div>
                <div class="form-group">
                    <label for="menus_object_type">{{ LANG.t('menu_object_type','Loại đối tượng') }}</label>
                    <input type="text" class="form-control" id="menus_object_type" name="menus_object_type" placeholder="" value="{{ data.getObjectType }}"/>
                </div>
                <div class="form-group">
                    <label for="menus_item_id">{{ LANG.t('menu_item_id','Id đối tượng') }}</label>
                    <input type="text" class="form-control" id="menus_item_id" name="menus_item_id" placeholder="{{ data.getItemId }}"/>
                </div>
                <div class="form-group">
                    <label for="menus_display_level">{{ LANG.t('menu_display_level','Cấp hiển thị') }}</label>
                    <input type="text" class="form-control" id="menus_display_level" name="menus_display_level" placeholder="" value="{{ data.getDisplayLevel }}"/>
                </div>
                <div class="form-group">
                    <label for="menus_url">{{ LANG.t('menu_url','Link') }}</label>
                    <select class="form-control select2" id="menus_url" name="menus_url">
                        {% for key, row in paths %}
                        <option value="{{ row.getAlias }}"{% if row.getAlias == data.getUrl %} selected{% endif %}>{{ row.getAlias }}</option>
                        {% endfor %}
                    </select>
                </div>
                <div class="form-group">
                    <label for="menus_target">{{ LANG.t('menu_target','Cách mở') }}</label>
                    <select class="form-control select2" id="menus_target" name="menus_target">
                        <option value="2" {% if data.getTarget == 2 %} selected{% endif %}>{{ LANG.t('menu_self','Cùng trang') }}</option>
                        <option value="1" {% if data.getTarget == 1 %} selected{% endif %}>{{ LANG.t('menu_blank','Trang mới') }}</option>
                    </select>
                </div>
                <div class="row">
                    <div class="col-xs-4"><label>{{ LANG.t('menu_status','Trạng thái') }}</label>
                        <div class="checkbox">
                            <input type="hidden" name="menus_status" value="0">
                            <input type="checkbox" id="menus_status" name="menus_status" class="minimal" value="1" {% if not data or data.getStatus %} checked {% endif %}> {{ LANG.t('menu_active',"Kích hoạt") }}
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.box-body -->
            {% if data.getId %}<input type="hidden" id="menus_id" name="menus_id" value="{{ data.getId }}" />{% endif %}
            <div class="box-footer">
                <button type="submit" class="btn btn-primary">{{ LANG.t('menu_save','Lưu') }}</button>
                <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL }}'">{{ LANG.t('menu_cancel',"Bỏ qua") }}</button>
            </div>
            <!-- /.box-footer-->
        </form>
    </div>
    <!-- /.box -->
</div>
{% endif %}
<div class="col-md-6">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{{ LANG.t('menu_structure',"Điều Chỉnh Cấu Trúc") }}</h3>
            {% if chosenid %}
            <div class="row">
                <div class="form-group">
                    <form id="frmam" name="frmam" role="form" class="form-horizontal" action="{{ MODULE_URL }}edit" method="post">
                    <label class="col-sm-2 control-label" for="c_menus_title">{{ LANG.t('menu_title',"Tiêu đề") }}</label>
                    <div class="col-sm-3">
                        <input class="form-control" type="text" id="c_menus_title" name="menus_title" value="{{ menus[chosenid].getTitle }}" />
                    </div>
                    <label class="col-sm-1 control-label" for="c_menus_title">{{ LANG.t('menu_key',"Khoá") }}</label>
                    <div class="col-sm-3">
                        <input class="form-control" type="text" id="c_menus_key" name="menus_key" value="{{ menus[chosenid].getKey }}" />
                    </div>
                    <div class="col-sm-3">
                        <button class="btn btn-success btn-save" type="button" title="{{ LANG.t('menu_btn_save', "Lưu chỉnh sửa cho menu này") }}"><i class="fa fa-save"></i></button>
                        <button class="btn btn-danger btn-delete" type="button" value="" title="{{ LANG.t('menu_btn_delete', "Xoá menu này") }}"><i class="fa fa-remove"></i></button>
                    </div>
                    </form>
                </div>
            </div>
            {% else %}<p>{{ LANG.t('menu_no_chosen',"Chưa có menu nào được chọn hay được tạo, Vui lòng chọn menu kế bên để điều chỉnh cấu trúc") }}</p>
            {% endif %}
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">

        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
    </div>
{% endblock %}
{% block custom_js %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/editable.tpl' %}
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
</script>
{% endblock custom_js %}
