<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric.min.js"></script>
<script src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js" type="text/javascript"></script>
{% include 'partials/date.picker.tpl' %}
{% include 'partials/daterange.picker.tpl' %}

<script>
new AutoNumeric.multiple('.vsprice', {
    decimalPlaces: {{ SETTING.s(REQUEST.vs(0) ~ '_price_number_decimal', 0) }}
});
// For numeric
$('#frm-class').submit(function(){
    $('.vsnumber').each(function(){
        $(this).val(AutoNumeric.unformat($(this).val()));
    });
});

// Remove an student in list
$('#user-list').on('click', '.remove-user', function(){
    var $userItem = $(this).parents('.user-record');

    if($(this).data('id') > 0) {
        $vsAdmin.post('{{ MODULE_URL }}deleteClassStudent', {
            data: { id: $(this).data('id') },
            success: function($response) {
                $userItem.remove();
                $elearning.resetUserNumber($('#user-list'));
            },
            fail: function($response) {
                notie.alert(3, $response.message, 3);
            }
        });
    }
    else {
        $userItem.remove();
        $elearning.resetUserNumber($('#user-list'));
    }
});
// Remove an item in option
$('#lesson-list').on('click','.remove-lesson',function(){
    var $lessonItem = $(this).parents('.lesson-record');
    // If item is not new one, make ajax delete
    if($(this).data('id') > 0) {
        $vsAdmin.post('{{ MODULE_URL }}deleteClassLesson', {
            data: { id: $(this).data('id') },
            success: function($response) {
                $lessonItem.remove();
            },
            fail: function($response) {
                notie.alert(3, $response.message, 3);
            }
        });
    }
    else $lessonItem.remove();
});

$('#lesson-list').on('hide','.lesson-autosave', function($e) {
    if($e.format(0,'yyyymmdd') != '') {
        $vsAdmin.post('{{ MODULE_URL }}updateClassLessonTime', {
            data: {
                id: $(this).data('id'),
                time: $e.format(0,'dd/mm/yyyy'),
                type: $(this).data('type')
            },
            success: function($response) { },
            fail: function($response) {}
        });
    }
});

$('.teacher-autosave').on('ifChecked ifUnchecked', function($e) {
    var $type = 'unassign';
    if($e.type == 'ifChecked') $type = 'assign';

    $vsAdmin.post('{{ MODULE_URL }}ClassUpdateTeacher', {
        data: { id: $(this).data('id'), class_id: $(this).data('class-id'), type: $type },
        success: function($response) {},
        fail: function($response) {}
    });
});

// Add articles process
$('.add-users').click(function(){
    var $itemIds = $('#user-list').find('input[name="ignore_user_ids[]"]');
    if($itemIds.length > 0) {
        $(this).data('params','&'+$itemIds.serialize());
    }
});

$('.add-lessons').click(function(){
    var $itemIds = $('#lesson-list').find('input[name="ignore_lesson_ids[]"]');
    if($itemIds.length > 0) {
        $(this).data('params','&'+$itemIds.serialize());
    }
});

$('.add-exercise').click(function(){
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
</script>

<script>
	$(document).ready(function(){
	    $("#sticker").sticky({topSpacing: 60, zIndex: 999});
	});

	// Remove an item in option
	$('#exercises-list').on('click','.remove-exercises',function(){
	    var removable = true;
	    var exercisesItem = $(this).parents('.exercises-item');
	    // If item is not new one, make ajax delete
	    if($(this).data('id') > 0) {
	        var url = '{{ MODULE_URL }}deleteexerciseobjects/{{ class.getId }}{{ lesson.getId }}';

	        $.get(url, { item_id: $(this).data('id'), item_type:$(this).data('type')})
	        .done(function(data){
	            if(data.result != true) {
	                // notie.alert(3, data.message, 3);
	                exercisesItem.remove();
	            }
	            else exercisesItem.remove();
	        })
	        .fail(function( jqXHR, textStatus ) {console.log('fail');
	            notie.alert(3, "Request failed: " + textStatus,3 );
	        });
	    }
	    else exercisesItem.remove();
	});



</script>
{% set langCode = LANG.getContentLanguage.getCode %}
<script>
$(document).ready(function() {
    $(".edit-user-limit-time").datepicker({
		format: "{{ SETTING.s('global_datepicker_format_' ~ langCode, 'dd/mm/yyyy') }}",
	}).on('changeDate', function($e) {
        var $limit = $(this).parents('.student-class-limit');
        $vsAdmin.post('{{ MODULE_URL }}updateStudentLimitTime', {
            data: {
                id: $(this).data('id'),
                time: $e.format(0,"dd/mm/yyyy")
            },
            success: function($response) {
                $limit.removeClass('expired');
                if($response.isExpired) {
                    $limit.addClass('expired');
                }
            },
            fail: function($response) {}
        });
	});
});

var $elearning = {
    resetUserNumber: function($container) {
        var $count = 1;
        $container.find('.user-no').each(function() {
            $(this).text($count);
            $count++;
        });
    },
    resetExerciseNumber: function($container) {
        var $count = 1;
        $container.find('.exercise-no').each(function() {
            $(this).text($count);
            $count++;
        });
    }
}
</script>
{% include 'partials/time.picker.tpl' %}
