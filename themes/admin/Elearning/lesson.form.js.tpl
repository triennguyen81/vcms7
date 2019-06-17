{% set categoryPrefix = 'lessons_' %}
{% include 'Category/checklist.js.tpl' %}
{% include 'partials/ajax.modal.tpl'%}
<script>
$('.add-exercise').click(function() {
    var $itemIds = $('#exercise-list').find('input[name="ignore_exercise_ids[]"]');
    if($itemIds.length > 0) {
        $(this).data('params','&'+$itemIds.serialize());
    }
});

$('#exercise-list').on('hide','.exercise-autosave', function($e) {
    if($e.format(0,'yyyymmdd') != '') {
        $vsAdmin.post('{{ MODULE_URL }}updateObjectExcerciseDeadline', {
            data: { id: $(this).data('id'), time: $e.format(0,'dd/mm/yyyy') },
            success: function($response) { },
            fail: function($response) {}
        });
    }
});

$('#exercise-list').on('click','.remove-exercise', function() {
    var $exerciseItem = $(this).parents('.exercise-record');

    if($(this).data('id') > 0) {
        $vsAdmin.post('{{ MODULE_URL }}deleteObjectExercise', {
            data: { id: $(this).data('id') },
            success: function($response) {
                $exerciseItem.remove();
                $elearning.resetExerciseNumber($('#exercise-list'));
            },
            fail: function($response) {
                notie.alert(3, $response.message, 3);
            }
        });
    }
    else {
        $userItem.remove();
        $elearning.resetExerciseNumber($('#exercise-list'));
    }
});

var $elearning = {
    resetExerciseNumber: function($container) {
        var $count = 1;
        $container.find('.exercise-no').each(function() {
            $(this).text($count);
            $count++;
        });
    }
}
</script>

{% include 'File/Input/container.js.tpl' %}
<script src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js" type="text/javascript"></script>
<script src="{{ VENDOR_THEME_URL }}bootstrap-number-input/bootstrap-number-input.js" type="text/javascript"></script>
<script>
$(document).ready(function(){
    $('#order').bootstrapNumber();
    $("#sticker").sticky({topSpacing: 60, zIndex: 999});
});
var rteHeight = 500;
</script>

{% include 'partials/date.picker.tpl' %}
