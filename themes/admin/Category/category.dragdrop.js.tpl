<script src="{{ VENDOR_THEME_URL }}jquery-sortable-lists/jquery-sortable-lists.min.js"></script>
<script>
// Drag & drop
var options = {
    placeholderClass: 'category-item-placeholder',
    hintClass: 'category-item-hint',
    hintWrapperClass: 'category-hint-wrapper',
    onChange: function( cEl )
    {
        var rootId = {{ rootCategory.getId }};
        var items = $('#category-items').sortableListsToArray();
        var item;

        items.forEach(function(entry) {
            if(entry.id==cEl.attr("id")) {
                item = entry;
                return;
            }
        });

        if(item.parentId == undefined) {
            item.parentId = rootId;
        }

        $vsAdmin.post('{{ MODULE_URL }}move', {
            data: { item_id: item.id, parent_id: item.parentId, order: item.order },
            success: function($response) {
                notie.alert(1, $response.message, 3);
            },
            fail: function($response) {
                notie.alert(3, $response.message, 3);
            }
        });
    },
    opener: {
        active: true,
        as: 'html',  // if as is not set plugin uses background image
        close: '<i class="fa fa-minus-circle text-red"></i>',  // or 'fa-minus c3',  // or './imgs/Remove2.png',
        open: '<i class="fa fa-plus-circle text-light-blue"></i>',  // or 'fa-plus',  // or'./imgs/Add2.png',
        openerClass: 'category-opener'
    },
    ignoreClass: 'clickable'
};
$('#category-items').sortableLists( options );
</script>
