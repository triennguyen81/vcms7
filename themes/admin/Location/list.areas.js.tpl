<script type="text/javascript">
/**
 * For quick edit form. Save button process.
 */
$('body').on('click', '.btn-save', function() {
    var $id = $(this).data('id');
    var $value = $('#input-'+$id).val();
    var $url = "{{ MODULE_URL }}edititem";
    $.post( $url, { area_id: $id, area_title: $value }, function(data) {
        if(data.status == false) {
            notie.alert(3, data.message, 3);
        }
        else {
            $('#area-content-'+$id).html(data.html);
            notie.alert(1, data.message, 3);
        }
    }).fail(function(jqXHR, textStatus) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});
/**
 * Cancel button process.
 */
$('body').on('click', '.btn-cancel', function() {
    var $id = $(this).data('id');
    var $url = "{{ MODULE_URL }}areaitem";
    $.get($url,{ area_id: $id },function(data) {
        if(data.status == false) {
            notie.alert(3, data.message, 3);
        } else {
            $('#area-content-'+$id).html(data.html);
            if($('#area-item-'+$id).children('ul').length > 0) {
                var $aElement = $('#area-content-'+$id).children('a');
                $aElement.data('loaded','true');
                setExpandState($aElement);
            }
        }
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});
// Get edit item form
function editItem($obj) {
    var $url = "{{ MODULE_URL }}edititem";
    var $id = $obj.data('id');
    $.get($url, { area_id: $id }, function(data) {
        if(data.status == true)
            $('#area-content-'+$id).html(data.html);
        else notie.alert(3, data.message, 3 );
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus, 3);
    });
}
$('body').on('dblclick', '.area-content', function() {
    editItem($(this));
});
$('body').on('click', '.btn-edit', function() {
    editItem($(this));
});

function setExpandState($obj) {
    var $areaId = $obj.data('id');
    $('#area-item-'+$areaId).children('ul').show('slow');

    $obj.removeClass('area-plus');
    $obj.addClass('area-minus');
    $obj.children('i').removeClass('fa-plus-circle text-green');
    $obj.children('i').addClass('fa-minus-circle text-red');
}

$('body').on('click','.area-plus', function(e) {
    e.preventDefault();
    if($(this).data('loaded')) {
        setExpandState($(this));
        return;
    }

    var $url = $(this).attr('href');
    var $areaId = $(this).data('id');
    var $this = $(this);
    $.get($url,{ area_id: $areaId })
    .done(function(data) {
        if(data.status === true) {
            var $list = $(data.html);
            $list.hide();
            $('#area-item-'+$areaId).append($list);
            $list.show('slow');
            $this.data('loaded', true);
            setExpandState($this);
        }
        else notie.alert(3, data.message, 3 );
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus, 3);
    });
});
$('body').on('click','.area-minus', function(e) {
    e.preventDefault();
    var $areaId = $(this).data('id');
    $('#area-item-'+$areaId).children('ul').hide('slow');
    $(this).removeClass('area-minus');
    $(this).addClass('area-plus');
    $(this).children('i').removeClass('fa-minus-circle text-red');
    $(this).children('i').addClass('fa-plus-circle text-green');
});
</script>
