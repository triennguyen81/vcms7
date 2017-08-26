<script type="text/javascript">
function saveLangItem(textarea) {
    blockPage();

    var itemid = textarea.data('id');
    var value = textarea.val();
    var languageid = {{ languageid }};

    var request = $.ajax({
        url: "{{ MODULE_URL }}saveitem",
        method: "POST",
        data: { itemid: itemid, value : value, languageid: languageid }
    });

    request.done(function(data) {
        if(data.result == true) {
            var $focused = $(':focus');
            notie.alert(1, data.message, 3);
            $('#btn-'+itemid).prop('disabled',true);
            $focused.focus();
        }
        else {
            notie.alert(3, data.message, 3);
        }
    });

    request.fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });

    unBlockPage();
}

$(document).ready(function(){
    $('#group-items').on('change','textarea', function() {
        saveLangItem($(this));
    });
    $('#group-items').on('keyup','textarea', function() {
        itemid = $(this).data('id');
        if($('#btn-'+itemid).is(':disabled')) {
            $('#btn-'+itemid).prop('disabled',false);
        }
    });
    $('#group-items').on('click','.btn-save',function(){
        itemid = $(this).data('id');
        saveLangItem($('#li-'+itemid));
    });

});
</script>
