<script src="{{ VENDOR_THEME_URL }}jquery-sortable-lists/jquery-sortable-lists.min.js"></script>
{% if ADMIN.isRoot %}
{% include 'partials/binarytree.reset.tpl' %}
{% endif %}
{% include 'partials/confirm.tpl' %}
{% include 'Menu/menuitem.html.js.tpl' %}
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
$vsAdmin.initCheckAll('#frm-articles', '#chkAllArt', '.chkArticle');
$vsAdmin.initCheckAll('#frm-category','#chkAllCat','.chkIdCat');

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
    var $url = '{{ MODULE_URL }}category';
    $vsAdmin.get($url,{
        data: { key: $(this).val() },
        success: function($response) {
            $("#categories").html($response.html);
        },
        fail: function($response) {
            $('#categories').html('<span class="text-red">'+$response.message+'</span>');
        }
    });
});
// If user are submit by press ENTER and focusing on search textbox
// do search instead
$('#frm-article-search').submit(function($e){
    var $focus = $(':focus');
    if($focus.attr('id') == 'article-keywords') {
        $e.preventDefault();
        $('#btn-article-search').trigger('click');
    }
});
// Search article
$('#btn-article-search').click(function() {
    var $keywords = $('#article-keywords').val();
    var $url = '{{ MODULE_URL }}searcharticle';

    $vsAdmin.post($url, {
        data: { keywords: $keywords },
        success: function($response) {
            $("#article-result").html($response.html);
        },
        fail: function($response) {
            $('#article-result').html('<span class="text-red">'+$response.message+'</span>');
        }
    });
});
</script>
