<script type="text/javascript">
$(document).ready(function() {
    $("#frm-label").validate({
        rules: {
            title: {
                required: true
            },
            parent_id: {
                required: true
            },
        }
    });
});
// Drag & drop
var options = {
    placeholderClass: 'label-item-placeholder',
    hintClass: 'label-item-hint',
    hintWrapperClass: 'label-hint-wrapper',
    onChange: function( cEl )
    {
        var items = $('#label-items').sortableListsToArray();
        var item;
        var url = "{{ MODULE_URL }}move";
        items.forEach(function(entry) {
            if(entry.id==cEl.attr("id")) {
                item = entry;
                return;
            }
        });
        $.post( url, { item_id: item.id, parent_id: item.parentId, order: item.order }, function(msg) {
            if(msg=='true') {
                var successMsg = "{% lang noedit label_move_success = 'Vị trí mới đã được lưu' %}";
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
        active: true,
        as: 'html',  // if as is not set plugin uses background image
        close: '<i class="fa fa-minus-circle text-red"></i>',  // or 'fa-minus c3',  // or './imgs/Remove2.png',
        open: '<i class="fa fa-plus-circle text-light-blue"></i>',  // or 'fa-plus',  // or'./imgs/Add2.png',
        openerClass: 'label-opener'
    },
    ignoreClass: 'clickable'
};
$('#label-items').sortableLists( options );

$('body').on('click', '.btn-edit', function() {
    var $url = "{{ MODULE_URL }}edititem";
    var $id = $(this).data('id');
    $vsAdmin.get($url, {
        data: { label_id: $id },
        success: function($response) {
            $('#label-content-'+$id).html($response.html);
        },
        fail: function($response) {
            notie.alert(3, $response.message, 3);
        }
    });
});

$('body').on('dblclick', '.label-content', function() {
    $($(this).data('target')).trigger('click');
});

$('body').on('click', '.btn-save', function() {
    var $id = $(this).data('id');
    var $title = $('#input-'+$id).val();
    var $url = "{{ MODULE_URL }}edititem";

    $vsAdmin.post($url, {
        data: { id: $id, title: $title },
        success: function($response) {
            $('#label-content-'+$id).html($response.html);
            notie.alert(1, $response.message, 3);
        },
        fail: function($response) {
            notie.alert(3, $response.message, 3);
        }
    });
});
</script>
