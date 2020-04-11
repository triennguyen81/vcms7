<script>
function saveLangItem($target) {
    $vsAdmin.blockPage();
    $vsAdmin.post('{{ MODULE_URL }}saveitem', {
        data: {
            language_id: $target.data('language-id'),
            item_id: $target.data('id'),
            value: $target.val()
        },
        success: function($response) {
            var $focused = $(':focus');
            
            notie.alert(1, $response.message, 3);
            $($target.data('btn-save')).prop('disabled', true);

            $focused.focus();
        },
        fail: function($response) {
             notie.alert(3, $response.message, 3);
        }
    });

    $vsAdmin.unblockPage();
}

$(document).ready(function(){
    $('#group-items').on('change','textarea', function() {
        saveLangItem($(this));
    });

    $('#group-items').on('keyup','textarea', function() {
        var $btn = $($(this).data('btn-save'));
        if($btn.is(':disabled')) {
            $btn.prop('disabled',false);
        }
    });

    $('#group-items').on('click','.btn-save',function(){
        saveLangItem($($(this).data('target')));
    });

});
</script>
