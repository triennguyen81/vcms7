<script src="{{ VENDOR_THEME_URL }}jquery-sortable-lists/jquery-sortable-lists.min.js"></script>
<script type="text/javascript">
// Drag & drop
var options = {
    placeholderClass: 'menu-item-placeholder',
    hintClass: 'menu-item-hint',
    hintWrapperClass: 'menu-hint-wrapper',
    isAllowed: function( cEl, hint, target )
    {
        // Be carefull if you test some ul/ol elements here.
        // Sometimes ul/ols are dynamically generated and so they have not some attributes as natural ul/ols.
        // Be careful also if the hint is not visible. It has only display none so it is at the previouse place where it was before(excluding first moves before showing).
        // Check if current is parent
        if(cEl.data('isparent')=='1') {
            // Does not allow to move it to level inside
            if(!hint.parent().is('ul#sidebar-menu'))
            {
                hint.removeClass('hint-allow');
                hint.addClass('hint-disallow');
                return false;
            }
        }
        else {
            // Does not allow to move to level 3 and deeper
            if(target.data('ischild')) {
                hint.removeClass('hint-allow');
                hint.addClass('hint-disallow');
                return false;
            }
        }

        hint.removeClass('hint-disallow');
        hint.addClass('hint-allow');
        // If a child move to level 1, reset it is child attribute
        if(cEl.data('ischild') && hint.parent().is('ul#sidebar-menu')) {
            cEl.data('ischild','');
        }
        // If a level 1 move to deeper, set its ischild
        if(cEl.data('isparent')!='1' && !hint.parent().is('ul#sidebar-menu')) {
            cEl.data('ischild','1');
        }
        return true;
    },
    onChange: function( cEl )
    {
        var menuitems = $('#sidebar-menu').sortableListsToArray();
        var menuitem;
        var url = "{{ BASE_URL }}{{ BASE_ADMIN }}?vs=adminmenu/move";
        menuitems.forEach(function(entry) {
            if(entry.id==cEl.attr("id")) {
                menuitem = entry;
                return;
            }
        });
        $.post( url, { item_id: menuitem.id, parent_id: menuitem.parentId, order: menuitem.order }, function(msg) {
          if(msg == 'true') {
              var successMsg = '{% lang noedit adminmenu_move_success = "Vị trí mới đã được lưu" %}';
              notie.alert(1,successMsg,3);
          }
          else {
              notie.alert(3,msg,3);
          }
        }).fail(function(jqXHR, textStatus) {
            notie.alert(3, "Request failed: " + textStatus,3 );
        });
    },
    opener: {
        active: false,
        as: 'html',  // if as is not set plugin uses background image
    },
    ignoreClass: 'clickable'
};
$('#sidebar-menu').sortableLists( options );
</script>
