{% extends 'layout.tpl' %}
{% block custom_css %}
{% include 'Category/category.item.css.tpl' %}
{% endblock custom_css %}
{% block header %}{% lang category_header = 'Quản lý Danh mục' %}{% endblock %}
{% block body %}
<div class="col-md-6">
    {% include 'Category/form.tpl' %}
</div>
<div class="col-md-6">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang category_list = 'Danh sách Danh mục' %}</h3>
            {% if ADMIN.isRoot %}<div class="pull-right">
                <button data-toggle="modal" data-target="#modal-reset" data-objurl="{{ MODULE_URL }}reset/{{ REQUEST.vs(2) }}" title="{% lang noedit category_btn_reset = "Thiết lập lại vị trí" %}" class="btn btn-default"><i class="fa fa-retweet"></i></button>
                <button data-toggle="modal" data-target="#modal-migrate" title="{% lang noedit category_move_btn_title = "Chuyển danh mục đến module khác" %}" class="btn btn-info"><i class="fa fa-code-fork"></i></button>
            </div>{% endif %}
        </div>
        <!-- /.box-header -->
        <div class="box-body no-padding">
            {% include 'Category/categories.tpl' %}
        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
</div>
{% endblock %}
{% block custom_js %}
{% if SETTING.s(REQUEST.vs(2) ~ '_allow_select_attribute', 0) %}
<div id="product_attributes" class="tab-pane">
    {% include 'Category/attribute.js.tpl' %}
</div><!-- #product_attributes -->
{% endif %}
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
{% include 'Category/migrate.modal.tpl' %}
{% endif %}
{% include 'Category/category.js.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript">
$("#frm").validate({
    rules: {
        title: {
            required: true
        },
        slug: {
            required: true
        },
        parent_id: {
            required: true
        },
        modules_class: {
            required: true
        }
    }
});

$("#sticker").sticky({topSpacing: 60, zIndex: 999});
// Drag & drop
var options = {
    placeholderClass: 'menu-item-placeholder',
    hintClass: 'menu-item-hint',
    hintWrapperClass: 'menu-hint-wrapper',
    onChange: function( cEl )
    {
        var rootId = {{ rootCategory.getId }};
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
function editItem($obj) {
    var $url = "{{ MODULE_URL }}edititem";
    var $id = $obj.data('id');
    $.get($url,{ item_id: $id, module: '{{ module }}' },function(data) {
        if(data.status == true)
            $('#menu-content-'+$id).html(data.html);
        else notie.alert(3, data.message, 3 );
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus, 3);
    });
}
$('.menu-content').dblclick(function() {
    editItem($(this));
});
</script>
{% endblock custom_js %}
