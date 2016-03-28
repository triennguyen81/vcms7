<script src="{{ VENDOR_THEME_URL }}jquery-sortable-lists/jquery-sortable-lists.min.js"></script>
<script type="text/javascript">
// Drag & drop
var options = {
    placeholderClass: 'menu-item-placeholder',
    hintClass: 'menu-item-hint',
    hintWrapperClass: 'menu-hint-wrapper',
    isAllowed: function( cEl, hint, target )
    {console.log(hint.parents('li').data('module'));
        // Be carefull if you test some ul/ol elements here.
        // Sometimes ul/ols are dynamically generated and so they have not some attributes as natural ul/ols.
        // Be careful also if the hint is not visible. It has only display none so it is at the previouse place where it was before(excluding first moves before showing).
        if( typeof target.data('module') !== 'undefined' || typeof hint.parents('li').data('module') == 'undefined')
        {
            hint.css('background-color', '#f00');
            hint.css('border-color', '#fff');
            return false;
        }
        else
        {
            hint.css('background-color', '#f4f4f4');
            hint.css('border-color', '#f00');
            return true;
        }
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
        $.post( url, { item_id: menuitem.id, order: menuitem.order }, function(msg) {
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
