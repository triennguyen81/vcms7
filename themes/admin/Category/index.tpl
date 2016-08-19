{% extends 'layout.tpl' %}
{% block custom_css %}
{% include 'Category/menuitem_css.tpl' %}
<style type="text/css">
    .sticky-wrapper{
        width: 113px
    }
</style>
{% endblock custom_css %}
{% block header %}{% lang categories_header = 'Quản lý Danh mục' %}{% endblock %}
{% block body %}
<div class="col-md-6">
    {% hasperm 'category/edit' 'category/add' %}
    <!-- Default box -->
    <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}{% if not edit %}index{%else%}edit{% endif %}/{{ module }}" method="post" enctype="multipart/form-data">
    {% if data.getId %}<input type="hidden" id="categories_id" name="categories_id" value="{{ data.getId }}" />{% endif %}
    <div class="box">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not edit %}{% lang categories_create_title = 'Tạo Danh mục mới' %}
                {% else %}{% lang categories_edit_title = 'Chỉnh sửa Danh mục: ' %} <b>{{ data.getTitle }}</b>{% endif %}
            </h3>

            <div id="sticker" class="btn-group pull-right">
                <button type="submit" class="btn btn-primary">{% lang categories_save = 'Lưu' %}</button>
                <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL }}index/{{ REQUEST.vs(2) }}'">{% lang categories_cancel = 'Bỏ qua' %}</button>
            </div>
        </div><!-- .box-header -->
        <div class="box-body">
            <div class="form-group">
                <label for="categories_title">{% lang categories_title = 'Tiêu đề' %} <small class="label bg-red">{% lang categories_required = 'Bắt buộc' %}</small></label>
                <input type="text" class="form-control inputSlug" id="categories_title" name="categories_title" placeholder="" value="{{ data.getTitle }}">
            </div>
            <div class="form-group">
                <label for="categories_slug">{% lang categories_slug = 'SEO link' %} <small class="label bg-red">{% lang categories_required = 'Bắt buộc' %}</small></label>
                <input type="text" class="form-control returnSlug" id="categories_slug" name="categories_slug" placeholder="" value="{{ data.getSlug }}"/>
            </div>
            <div class="form-group">
                <label>{% lang categories_parent_id = 'Danh mục cha' %} <small class="label bg-red">{% lang categories_required = 'Bắt buộc' %}</small></label>
                <select class="form-control select2" id="categories_parent_id" name="categories_parent_id">
                    {% for key, row in list %}
                    <option value="{{ row.getId }}"{% if row.getId == data.getParentId %} selected{% endif %}>{{ row.getCategoryTitle() }}</option>
                    {% endfor %}
                </select>
            </div>
            <div class="form-group">
                <label for="categories_intro">{% lang categories_intro = 'Intro' %}</label>
                <textarea rows="3" class="form-control" id="categories_intro" name="categories_intro" placeholder="">{{ data.getIntro }}</textarea>
            </div>
            {% if SETTING.s(REQUEST.vs(2) ~ '_category_file_image' , '0') %}
                {% set fileSettingGroup = REQUEST.vs(2) ~ '_category' %}
                {% include "File/data.tpl" %}
            {% endif %}
            {% if SETTING.s(REQUEST.vs(2) ~ '_category_file_icon' , '0') %}
                {% set fileObjectType = 'category_icon' %}
                {% set fileSettingGroup = REQUEST.vs(2) ~ '_category_icon' %}
                {% set listFiles = listFilesIcon %}
                {% include "File/data.tpl" %}
            {% endif %}
            {% if listAttributeGroups is not empty and SETTING.s(REQUEST.vs(2) ~ '_category_allow_attribute', 0) %}
                <div class="form-group">
                    <label>{% lang categories_select_attribute_group = 'Chọn nhóm thuộc tính' %}</label>
                    <select name="attribute_group" class="form-control">
                    {% for groupId,group in listAttributeGroups %}
                        <option value="{{ group.getId }}"{{ attributeGroupSelected.getId == group.getId ? ' selected="selected"' }}>
                            {{ group.getTitle }}
                        </option>
                    {% endfor %}
                    </select>
                </div>
            {% endif %}
            <div class="form-group">
                <label for="categories_title_tag">{% lang categories_title_tag = 'Tag tiêu đề' %}</label>
                <input type="text" class="form-control" id="categories_title_tag" name="categories_title_tag" placeholder="" value="{{ data.getTitleTag }}"/>
            </div>
            <div class="form-group">
                <label for="categories_keyword">{% lang global_meta_keyword = 'Thẻ Meta keyword' %}</label>
                <input type="text" class="form-control" id="categories_keyword" name="categories_keyword" placeholder="" value="{{ data.getKeyword }}"/>
            </div>
            <div class="form-group">
                <label for="categories_description">{% lang global_meta_description = 'Thẻ Meta description' %}</label>
                <input type="text" class="form-control" id="categories_description" name="categories_description" placeholder="" value="{{ data.getDescription }}"/>
            </div>
            <div class="row">
                <div class="col-xs-4"><label>{% lang categories_status = 'Trạng thái' %}</label>
                    <div class="checkbox">
                        <input type="hidden" name="categories_status" value="0">
                        <input type="checkbox" id="categories_status" name="categories_status" class="minimal" value="1" {% if not data or data.getStatus %} checked {% endif %}> {% lang categories_active = 'Kích hoạt' %}
                    </div>
                </div>
            </div>
            {% if datasetting %}
            {% include 'Category/categorydata.tpl' %}
            {% endif %}
            </div><!-- .box-body -->
            {#<div class="box-footer">
                <button type="submit" class="btn btn-primary">{% lang categories_save = 'Lưu' %}</button>
                <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL }}'">{% lang categories_cancel = 'Bỏ qua' %}</button>
            </div>
            <!-- /.box-footer-->#}
    </div>
    </form>
    <!-- /.box -->
    {% endperm %}
</div>
<div class="col-md-6">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang categories_list = 'Danh sách Danh mục' %}</h3>
            {% if ADMIN.isRoot %}<div class="pull-right"><button data-toggle="modal" data-target="#modal-reset" data-objurl="{{ MODULE_URL }}reset/{{ REQUEST.vs(2) }}" title="{% lang noedit category_btn_reset = "Thiết lập lại vị trí" %}" class="btn btn-default"><i class="fa fa-retweet"></i></button></div>{% endif %}
        </div>
        <!-- /.box-header -->
        <div class="box-body no-padding">
            {% include 'Category/menu.tpl' %}
        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
</div>
{% endblock %}
{% block custom_js %}
<script src="{{ VENDOR_THEME_URL }}jquery-sortable-lists/jquery-sortable-lists.min.js"></script>
{% if not edit %}
{% include 'partials/slug.tpl' %}
{% endif %}
{% include 'partials/rte.tpl' %}
{% include 'partials/filer.tpl' %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'partials/confirm.tpl' %}
{% if ADMIN.isRoot %}
{% include 'partials/binarytree.reset.tpl' %}
{% endif %}
{% include 'Category/itemhtml_js.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        $("#frm").validate({
            rules: {
                categories_title: {
                    required: true
                },
                categories_slug: {
                    required: true
                },
                categories_parent_id: {
                    required: true
                },
                categories_modules_class: {
                    required: true
                }
            }
        });

        $("#sticker").sticky({topSpacing: 60, zIndex: 999});
    });
});
// Drag & drop
var options = {
    placeholderClass: 'menu-item-placeholder',
    hintClass: 'menu-item-hint',
    hintWrapperClass: 'menu-hint-wrapper',
    onChange: function( cEl )
    {
        var rootId = {{ cateRoot.getId }};
        var items = $('#menu-items').sortableListsToArray();
        var item;
        var url = "{{ MODULE_URL }}move";

        items.forEach(function(entry) {
            if(entry.id==cEl.attr("id")) {
                item = entry;
                return;
            }
        });

        if(item.parentId == undefined) {
            item.parentId = rootId;
        }

        $.post( url, { item_id: item.id, parent_id: item.parentId, order: item.order }, function() {
            var msg = "{% lang noedit menu_move_success = 'Vị trí mới đã được lưu' %}";
            notie.alert(1,msg,3);
        }).fail(function(jqXHR, textStatus) {
            notie.alert(3, "Request failed: " + textStatus,3 );
        });
    },
    opener: {
        active: true,
        as: 'html',  // if as is not set plugin uses background image
        close: '<i class="fa fa-minus-circle text-red"></i>',  // or 'fa-minus c3',  // or './imgs/Remove2.png',
        open: '<i class="fa fa-plus-circle text-light-blue"></i>',  // or 'fa-plus',  // or'./imgs/Add2.png',
        openerClass: 'menu-opener'
    },
    ignoreClass: 'clickable'
};
$('#menu-items').sortableLists( options );

// Get edit item form
function editItem(obj) {
    var url = "{{ MODULE_URL }}edititem";
    var id = obj.attr('data-id');
    $.get(url,{ item_id: id },function(data) {
        $('#menu-content-'+id).html(data);
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
}
$('.menu-content').dblclick(function() {
    editItem($(this));
});
</script>
{% endblock custom_js %}
