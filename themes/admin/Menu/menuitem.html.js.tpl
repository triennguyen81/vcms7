<script>
$('body').on('submit', '#frm-menu-image', function($e) {
    $e.preventDefault();

    $vsAdmin.post($(this).attr('action'), {
        data: $(this).serialize(),
        success: function($response) {
            $('#menu-image-message').text('').hide();
            $('.ekko-lightbox .close').trigger('click');
        },
        fail: function($response) {
            $('#menu-image-message').text($response.message).show();
        }
    });
});

$(document).click(function(e){
    if($(e.target).closest('.dropdown-menu-items').length != 0
    || $(e.target).closest('.menu-dropdown').length != 0) return;
    if($(e.target).closest('.dropdown-menu-items').length == 0) {
        $('.dropdown-menu-items').hide();
        $('.dropdown-menu-items').data('show',false);
    }
});
$('body').on('click', '.menu-dropdown', function() {
    $('.dropdown-menu-items').hide();

    var $target = $($(this).data('target'));
    if($target.data('show') != true) $target.show().data('show', true);
    else $target.data('show', false);
});

// Menu content double click action
$('body').on('dblclick','.menu-content',function() {
    editItem($(this));
});
// Menu edit button click
$('body').on('click','.btn-edit-menu',function() {
    editItem($(this));
});
// Get edit item form
function editItem($obj) {
    var $url = "{{ MODULE_URL }}edititem";
    var $menuId = $obj.data('id');
    $vsAdmin.get($url, {
        data: { menu_id: $menuId },
        success: function($response){
            $('#menu-content-'+$menuId).html($response.html);
        },
        fail: function($response) {
            notie.alert(3, $response.message, 3);
        }
    });
}
// Click event for save menu title button
$('body').on('click','.btn-save-menu-title', function() {
    var $menuId = $(this).data('id');
    var $url = "{{ MODULE_URL }}edititem";
    $vsAdmin.post($url, {
        data: $('#frm-menu-item-'+$menuId).serialize(),
        success: function($response) {
            $('#menu-content-'+$menuId).html($response.html);
            notie.alert(1, $response.message, 3);
        },
        fail: function($response) {
            notie.alert(3,$response.message,3);
        }
    });
});

$('body').on('click','.btn-cancel-menu-title', function() {
    var $id = $(this).data('id');
    var $url = "{{ MODULE_URL }}menuitem";
    $.get($url,{ item_id: $id },function(result) {
        if(result.status == true) $('#menu-content-'+$id).html(result.html);
        else notie.alert(3, result.message, 3);
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});

$('body').on('click', '.menu-visible', function(){
    var $url = '{{ MODULE_URL }}visible';
    var $menuId = $(this).data('id');
    var $visible = $(this).data('visible');
    var $target = $(this);

    $vsAdmin.post($url, {
        data: { menu_id: $menuId, visible: $visible },
        success: function($response) {
            $target.parents('.dropdown-menu-items').find('i').removeClass('text-green').addClass('text-white');
            $target.find('i').addClass('text-green');
            notie.alert(1, $response.message, 3);
        },
        fail: function($response) {
            notie.alert(3, $response.message, 3);
        }
    });
});

$('.target').click(function() {
    var url = "{{ MODULE_URL }}target";
    var id = $(this).attr('data-id');
    var type = $(this).attr('data-type');
    var aid = $(this).attr('id');
    $.post( url, { item_id: id, type: type }, function(data) {
        if (data['error_msg'] == '') {
            $('i.i'+id).removeClass('text-green').addClass('text-white');
            $('#i'+aid).addClass('text-green');
            notie.alert(1, data['success_msg'], 3);
        } else {
            notie.alert(3, data['error_msg'], 3);
        }
    }).fail(function(jqXHR, textStatus) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});
</script>
