<script src="{{ VENDOR_THEME_URL }}jquery-sortable-lists/jquery-sortable-lists.min.js"></script>
{% if ADMIN.isRoot %}
{% include 'partials/binarytree.reset.tpl' %}
{% endif %}
{% include 'partials/modal.confirm.tpl' %}
{% include 'Menu/menuitem.html.js.tpl' %}
{% include 'File/Input/container.js.tpl' %}
<script>
// Drag & drop
var $options = {
    placeholderClass: 'menu-item-placeholder',
    hintClass: 'menu-item-hint',
    hintWrapperClass: 'menu-hint-wrapper',
    onChange: function( cEl )
    {
        // Get menu items
        var $menuItems = $('#menu-items').sortableListsToArray();
        var $menuItem;
        var $url = "{{ MODULE_URL }}move";
        // Identify which menu is moved
        $menuItems.forEach(function($entry) {
            if($entry.id == cEl.attr("id")) {
                $menuItem = $entry;
                return;
            }
        });

        $vsAdmin.post($url, {
            data: { item_id: $menuItem.id, parent_id: $menuItem.parentId, order: $menuItem.order },
            success: function($response) {
                notie.alert(1, $response.message, 3);
            },
            fail: function($response) {}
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
$('#menu-items').sortableLists( $options );
</script>
<script>
$vsAdmin.initCheckAll('#frm-articles', '#chkAllArt', '.chkArticle');
$vsAdmin.initCheckAll('#frm-category','#chkAllCat','.chkIdCat');

// Custom link validate
$("#frm-customlink").validate({
    rules: {
        title: {
            required: true
        },
        url: {
            required: true
        }
    },
    messages: {
        title: {
            required: "{% lang noedit menu_custom_link_required_title = 'Bạn chưa nhập vào tiêu đề' %}",
        },
        url: {
            required: "{% lang noedit menu_custom_link_required_url = 'Bạn chưa nhập vào đường dẫn' %}",
        }
    }
});

// Get module categories
$("#module-category").change(function() {
    var $url = '{{ MODULE_URL }}category';

    if ($(this).val() != '') {
        $vsAdmin.get($url,{
            data: { key: $(this).val() },
            success: function($response) {
                $("#categories").html($response.html);
            },
            fail: function($response) {
                $('#categories').html('<span class="text-red">'+$response.message+'</span>');
            }
        });
    }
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
