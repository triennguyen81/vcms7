
<script src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js" type="text/javascript"></script>

<script type="text/javascript">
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

$('.add-exercises').click(function(){
    var $itemIds = $('#exercises-list').find('input[name="ignore_exercise_ids[]"]');
    if($itemIds.length > 0) {
        $(this).data('params','&'+$itemIds.serialize());
    }
});
</script>

<script type="text/javascript">
	$(document).ready(function(){
	    $("#sticker").sticky({topSpacing: 60, zIndex: 999});
	});

	// Remove an item in option
	$('#lesson-list').on('click','.remove-lesson',function(){
	    var removable = true;
	    var productItem = $(this).parents('.article-item');
	    // If item is not new one, make ajax delete
	    if($(this).data('id') > 0) {
	        var url = '{{ MODULE_URL }}deletelesson/{{ class.getId }}';
	        $.get(url, { item_id: $(this).data('id')})
	        .done(function(data){
	            if(data.result != true) {
	                // notie.alert(3, data.message, 3);
	                productItem.remove();
	            }
	            else productItem.remove();
	        })
	        .fail(function( jqXHR, textStatus ) {console.log('fail');
	            notie.alert(3, "Request failed: " + textStatus,3 );
	        });
	    }
	    else productItem.remove();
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
	// Remove an student in list
	$('#user-list').on('click','.remove-user',function(){
	    var removable = true;
	    var userItem = $(this).parents('.user-item');
	    
	    if($(this).data('id') > 0) {
	        var url = '{{ MODULE_URL }}deleteuser/{{ class.getId }}';
	        $.get(url, { item_id: $(this).data('id')})
	        .done(function(data){
	            if(data.result != true) {
	                // notie.alert(3, data.message, 3);
	                userItem.remove();
	            }
	            else userItem.remove();
	        })
	        .fail(function( jqXHR, textStatus ) {console.log('fail');
	            notie.alert(3, "Request failed: " + textStatus,3 );
	        });
	    }
	    else userItem.remove();
	});


</script>

{% include 'partials/date.picker.tpl' %}
<script type="text/javascript">
{% set langCode = Lang.getContentLanguage.getCode %}
jQuery(function ($) {
    $(document).ready(function() {
        $(".edit-limit").datepicker({        	 
			format: "{{ SETTING.s('global_datepicker_format_' ~ langCode, 'dd/mm/yyyy') }}",
		}).on('changeDate', function(e) {
	       	var id=$(this).data('id');
	       	var classId={{class.getId}};
	        var url = '{{ MODULE_URL }}updateLimit';
	        $.ajax({
	            url: url,
	            type: 'POST',
	            data: {id:id,classId:classId,date:e.format(0,"dd/mm/yyyy")},
	            success:function(result){
	            	if(result.result){
	                	$('.limit-'+id).css('border-color','#fff');
	                	$('.limit-'+id+' i').css('color','#000');
	                	$('.limit-'+id+' i').removeClass('fa-hourglass-end');
	                	$('.limit-'+id+' i').addClass('fa-hourglass-start');
	            	}
	            }
	        });
    	});
    })
});
</script>

{% include 'partials/time.picker.tpl' %}
