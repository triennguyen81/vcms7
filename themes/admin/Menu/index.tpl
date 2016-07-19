{% extends 'layout.tpl' %}
{% block custom_css %}
{% include 'Menu/menuitem_css.tpl' %}
<style type="text/css">
#article-result, #categories {
    padding: 5px 0;
}
</style>
{% endblock %}
{% block header %}{% lang menu_header = "Quản lý Menu" %}{% endblock %}
{% block body %}
{% hasperm 'menu/add' 'menu/edit' %}
<div class="col-md-5">
    <div class="nav-tabs-custom">
        <ul class="nav nav-tabs">
            <li class="active"><a href="#tab_1" data-toggle="tab">{% lang menu_choose_menu = "Chọn menu để chỉnh sửa" %}</a></li>
            <li><a href="#tab_2" data-toggle="tab">{% lang menu_or_create_new = "Hoặc tạo menu mới" %}</a></li>
        </ul>
        <div class="tab-content">
            <div class="tab-pane active" id="tab_1">
                <div class="row">
                    <div class="col-md-12">
                    <form id="frmch" name="frmch" role="form" action="{{ MODULE_URL }}choose" method="post">
                        <div class="input-group">
                            <select class="form-control" name="menus_id">
                            {% for menu in menus %}
                                <option value="{{ menu.getId }}"{% if menu.getId == chosenid %} selected{% endif %}>{{ menu.getTitle }} ({{ menu.getKey }})</option>
                            {% endfor %}
                            </select>
                            <span class="input-group-btn">
                                <button type="submit" class="btn btn-primary">{% lang menu_btn_choose = "Chọn" %}</button>
                            </span>
                        </div>
                    </form>
                    </div>
                </div>
            </div>
            <div class="tab-pane" id="tab_2">
                <div class="row">
                    <div class="col-md-12">
                        <form id="frmam" name="frmam" role="form" class="form-horizontal" action="{{ MODULE_URL }}add" method="post">
                            <div class="input-group">
                                <input placeholder="{% lang menu_new_placeholder = "Nhập vào tên menu" %}" class="form-control" type="text" id="c_menus_title" name="menus_title" />
                                <span class="input-group-btn">
                                    <button type="submit" class="btn btn-primary">{% lang menu_btn_add = "Thêm" %}</button>
                                </span>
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
                {% lang menu_create_title = "Thêm Vào Menu" %}
            </h3>
        </div>
        <div class="box-body">
            <div class="box-group" id="accordion">
                {% include 'Menu/frm_customlink.tpl' %}
                {% include 'Menu/frm_article.tpl' %}
                {% include 'Menu/frm_categories.tpl' %}
            </div>
        </div>
    </div>
    <!-- /.box -->
</div>
</hasperm>
{% endperm %}
<div class="col-md-7">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang menu_structure = "Điều Chỉnh Cấu Trúc" %}</h3>
            {% if chosenid %}
            <div class="row">
                <div class="form-group menu-edit">
                    <form id="frmam" name="frmam" role="form" class="form-horizontal" action="{{ MODULE_URL }}edit" method="post">
                    <div class="col-sm-6">
                        <input class="form-control" type="text" id="c_menus_title" name="menus_title" value="{{ menus[chosenid].getTitle }}" />
                    </div>
                    <div class="col-sm-3"><label class="control-label">({{ menus[chosenid].getKey }})</label></div>
                    <div class="col-sm-3">
                        <div class="btn-group pull-right">
                            <button class="btn btn-success btn-save" type="button" title="{% lang noedit menu_btn_save = "Lưu chỉnh sửa cho menu này" %}"><i class="fa fa-save"></i></button>
                            {% if ADMIN.isRoot %}<button type="button" data-toggle="modal" data-target="#modal-reset" data-objurl="{{ MODULE_URL }}reset" title="{% lang noedit menu_btn_reset = "Thiết lập lại vị trí" %}" class="btn btn-default"><i class="fa fa-retweet"></i></button>{% endif %}
                            <button class="btn btn-danger btn-delete" data-objact="delete" data-objname="{{ menus[chosenid].getTitle }}" data-objid="{{ menus[chosenid].getId }}" data-toggle="modal" data-target="#modal-confirm" type="button" value="" title="{% lang noedit menu_btn_delete = "Xoá menu này" %}"><i class="fa fa-remove"></i></button>
                        </div>
                    </div>
                    </form>
                </div>
            </div>
            {% else %}<p>{% lang menu_no_chosen = "Chưa có menu nào được chọn hay được tạo, Vui lòng chọn menu kế bên để điều chỉnh cấu trúc" %}</p>
            {% endif %}
        </div>
        <!-- /.box-header -->
        <div class="box-body no-padding">
            {% include 'Menu/menu.tpl' %}
        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
    </div>
{% endblock %}
{% block custom_js %}
<script src="{{ VENDOR_THEME_URL }}jquery-sortable-lists/jquery-sortable-lists.min.js"></script>
{% include 'partials/editable.tpl' %}
{% if ADMIN.isRoot %}
{% include 'partials/binarytree.reset.tpl' %}
{% endif %}
{% include 'partials/confirm.tpl' %}
{% include 'Menu/menuitemhtml_js.tpl' %}
<script type="text/javascript">
// Drag & drop
var options = {
    placeholderClass: 'menu-item-placeholder',
    hintClass: 'menu-item-hint',
    hintWrapperClass: 'menu-hint-wrapper',
    onChange: function( cEl )
    {
        var menuitems = $('#menu-items').sortableListsToArray();
        var menuitem;
        var url = "{{ MODULE_URL }}move";
        menuitems.forEach(function(entry) {
            if(entry.id==cEl.attr("id")) {
                menuitem = entry;
                return;
            }
        });
        $.post( url, { item_id: menuitem.id, parent_id: menuitem.parentId,order: menuitem.order }, function() {
            var successMsg = "{% lang noedit label_move_success = 'Vị trí mới đã được lưu' %}";
            notie.alert(1,successMsg,3);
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
</script>
<script type="text/javascript">
$('.menu-content').dblclick(function() {
    editItem($(this));
});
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
</script>
<script type="text/javascript">
checkAll('chkAllCat','chkIdCat');
checkAll('chkAllArt','chkIdArt');

jQuery(function ($) {
    $(document).ready(function() {
        // Custom link validate
        $("#frm-customlink").validate({
            rules: {
                menus_title: {
                    required: true
                },
                menus_custom_links_url: {
                    required: true
                }
            }
        });
        // Get module categories
        $("#module-category").change(function() {
            blockPage();

            var key = $(this).val();
            var url = '{{ MODULE_URL }}category';

            $.get(url,{ key: key })
            .done(function(data) {
                $("#categories").html(data);
            })
            .fail(function( jqXHR, textStatus ) {
                notie.alert(3, "Request failed: " + textStatus,3 );
            });

            unBlockPage();
        });
        // Search article
        $('#article-search').click(function() {
            blockPage();

            var keywords = $('#article-keywords').val();
            var url = '{{ MODULE_URL }}searcharticle';

            $.post(url,{ keywords: keywords })
            .done(function(data) {
                $("#article-result").html(data);
            })
            .fail(function( jqXHR, textStatus ) {
                notie.alert(3, "Request failed: " + textStatus,3 );
            });

            unBlockPage();
        });
    });
});
</script>
{% endblock custom_js %}
