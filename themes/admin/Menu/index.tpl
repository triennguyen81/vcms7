{% extends 'layout.tpl' %}
{% block custom_css %}
<style>
.menu-items {
    list-style: none;
    padding: 0 30px;
}

.menu-items ul {
    padding-left: 20px;
}

.menu-item {
    background-color: #f4f4f4;
    color: #444;
    box-shadow: none;
    border: 1px solid #ddd !important;
    display: block;
    width: 100%;
    padding: 6px 12px;
    margin-bottom: 2px;
    font-size: 14px;
    font-weight: 400;
    line-height: 2;
    text-align: left;
    vertical-align: middle;
    border: 1px solid transparent;
}

.menu-item-placeholder {
    border: 1px dashed #ccc;
    margin-bottom:2px;
}

.menu-item-hint {
    background-color:#ccc;
    border:1px dashed #f00;
    margin-bottom: 2px;
}

.menu-opener {
    display: inline-block;
    float: left;
    margin-left: -35px;
    margin-right: 5px;
    font-size: 1.1em;
}

.check-list {
    list-style: none;
    padding: 0;
}
.check-list li {
    margin: 5px 0px;
}

.text-white {
    color: #fff;
}
</style>
{% endblock %}
{% block header %}{{ LANG.t('menu_header',"Quản lý Menu") }}{% endblock %}
{% block body %}
{% if ADMIN.hasPermission('menu/index') %}
<div class="col-md-5">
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
                        <label class="col-sm-1 control-label" for="c_menus_title">{{ LANG.t('menu_key',"Khoá") }}</label>
                        <div class="col-sm-3">
                            <input class="form-control" type="text" id="c_menus_key" name="menus_key" />
                        </div>
                        <div class="col-sm-1">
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
        <div class="box-body">
            <div class="box-group" id="accordion">
                <div class="panel box box-success">
                    <div class="box-header with-border">
                        <h4 class="box-title">
                            <a data-toggle="collapse" data-parent="#accordion" href="#collapseThree">
                                {{ LANG.t('menu_custom_link',"Liên kết tuỳ chỉnh") }}
                            </a>
                        </h4>
                    </div>
                    <div id="collapseThree" class="panel-collapse collapse in">
                        <form action="{{ MODULE_URL }}customlink" method="post" id="frm-customlink" name="frm-customlink">
                            <div class="box-body form-horizontal">
                                <div class="form-group">
                                    <label for="menus_title" class="col-sm-2 control-label">{{ LANG.t('menus_title',"Tiêu đề") }}</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="menus_title" name="menus_title" placeholder="{{ LANG.t('menus_title_placeholder',"Nhập vào tiêu đề") }}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="menus_custom_links_url" class="col-sm-2 control-label">{{ LANG.t('menus_url',"Link") }}</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="menus_custom_links_url" name="menus_custom_links_url" placeholder="{{ LANG.t('menus_url_placeholder',"http://") }}">
                                    </div>
                                </div>
                            </div>
                            <div class="box-footer">
                                <button class="btn btn-primary pull-right">{{ LANG.t('menu_btn_add',"Thêm") }}</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="panel box box-primary">
                    <div class="box-header with-border">
                        <h4 class="box-title">
                            <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
                            {{ LANG.t('menu_article_list',"Bài viết") }}
                            </a>
                        </h4>
                    </div>
                    <div id="collapseOne" class="panel-collapse collapse">
                        <div class="nav-tabs-custom">
                            <ul class="nav nav-tabs">
                                <li class="active"><a href="#art_1" data-toggle="tab">{{ LANG.t('menu_recent_article',"Mới nhất") }}</a></li>
                                <li><a href="#art_2" data-toggle="tab">{{ LANG.t('menu_search_article',"Tìm kiếm") }}</a></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane active" id="art_1">
                                    <form action="{{ MODULE_URL }}article" method="post">
                                        <div class="box-body">
                                            <ul class="check-list">
                                            {% for row in recentarticles %}
                                            <li><input value="{{ row.getId }}" name="chkIdArt[]" type="checkbox" class="minimal" /> {{ row.getTitle }}</li>
                                            {% endfor %}
                                            </ul>
                                        </div>
                                        <div class="box-footer">
                                            <input type="checkbox" name="chkAllArt" class="minimal" /> {{ LANG.t('menu_check_all',"Chọn tất cả") }}
                                            <button class="btn btn-primary pull-right">{{ LANG.t('menu_btn_add',"Thêm") }}</button>
                                        </div>
                                    </form>
                                </div>
                                <div class="tab-pane" id="art_2">
                                    Search form
                                </div>
                            </div>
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
                        <form action="{{ MODULE_URL }}category" method="post">
                            <div class="box-body">
                                <select class="form-control" id="module-category">
                                    {% for row in modulecategories %}
                                    <option value="{{ row.getKey }}">{{ row.getTitle }}</option>
                                    {% endfor %}
                                </select>
                                <div id="categories" class="form-group">
                                    {% include 'Menu/category.tpl' %}
                                </div>
                            </div>
                            <div class="box-footer">
                                <input name="chkAllCat" type="checkbox" class="minimal" /> &nbsp; <b>{{ LANG.t('menu_check_all',"Chọn tất cả") }}</b>
                                <button class="btn btn-primary pull-right">{{ LANG.t('menu_btn_add',"Thêm") }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /.box -->
</div>
{% endif %}
<div class="col-md-7">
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
                        <button data-objact="delete" data-objname="{{ menus[chosenid].getTitle }}" data-objid="{{ menus[chosenid].getId }}" data-toggle="modal" data-target="#modal-confirm"  class="btn btn-danger btn-delete" type="button" value="" title="{{ LANG.t('menu_btn_delete', "Xoá menu này") }}"><i class="fa fa-remove"></i></button>
                    </div>
                    </form>
                </div>
            </div>
            {% else %}<p>{{ LANG.t('menu_no_chosen',"Chưa có menu nào được chọn hay được tạo, Vui lòng chọn menu kế bên để điều chỉnh cấu trúc") }}</p>
            {% endif %}
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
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
{% include 'partials/confirm.tpl' %}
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
          var msg = '{{ LANG.t('menu_move_success',"Vị trí mới đã được lưu") }}';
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
$('.menu-content').dblclick(function() {
    editItem($(this));
});
$('.btn-edit').click(function() {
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

$('.target').click(function() {
    var url = "{{ MODULE_URL }}target";
    var id = $(this).attr('data-id');
    var type = $(this).attr('data-type');
    var aid = $(this).attr('id');
    $.post( url, { item_id: id, type: type }, function(data) {
        if(data == 'true') {
            var msg = '{{ LANG.t('menu_target_save',"Cách mở đã được chỉnh sang kiểu") }}: ' + type;
            $('i.i'+id).removeClass('text-green').addClass('text-white');
            $('#i'+aid).addClass('text-green');
            notie.alert(1,msg,3);
        }
        else {
            notie.alert(3,data,3);
        }
    }).fail(function(jqXHR, textStatus) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});
checkAll('chkAllCat','chkIdCat');
checkAll('chkAllArt','chkIdArt');

jQuery(function ($) {
    $(document).ready(function() {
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
    });
});
</script>
{% endblock custom_js %}
