/**
 * VS Location Object.
 * @type {Object}
 */
var $vsLocation = {
    areaSelectChain: function($data) {
        // Define $baseURL
        if(typeof $baseURL === 'undefined') $baseURL = $vs.baseURL();
        var $select = $($data.select);
        var $child = $($data.child);

        $('body').on('change', $data.select, function(){
            if($vsSystem.isDefined($data.disable)) {
                $.each($data.disable, function($index, $value){
                    $($value).prop('disabled', true);
                });
            }

            if($select.val() == 0) {
        		$child.prop('disabled',true);
        		return;
        	}
        	else $child.prop('disabled',false);

            var $url = $baseURL + 'location/children/';
        	$.post($url,{ parent_id: $select.val(), type: $data.type })
            .done(function(data){
        		if(data.status === true) {
        			var $first = $child.children(':first').clone();
        			$child.html('');
        			$child.append($first);
        			$.each(data.areas, function(id,title){
        				var $option = '<option value="'+id+'">'+title+'</option>';
        				$child.append($option);
        			});
        		}
        		else {
        			console.log(data.message);
        		}
        	})
        	.fail(function( jqXHR, textStatus ) {
        		console.log(textStatus);
        	});
        });
    }
};
