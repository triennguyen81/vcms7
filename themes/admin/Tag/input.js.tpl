<script type="text/javascript">
$(document).ready(function(){
	$(".input-tags").select2({
		tags: true,
		tokenSeparators: [','],
		createTag: function (params) {console.log(params);
		    var term = $.trim(params.term);

		    if (term === '') {
		      return null;
		    }

		    return {
		      id: term,
		      text: term,
		      newTag: true // add additional parameters
		    }
		  },
		multiple: true,
		ajax: {
			url: "{{ BASE_URL }}{{ BASE_ADMIN }}?vs=tag/suggest",
			dataType: 'json',
			delay: 250,
			data: function (params) {
				return {
					keyword: params.term, // search term
					page: params.page
				};
			},
			processResults: function (data, params) {
				// parse the results into the format expected by Select2
				// since we are using custom formatting functions we do not need to
				// alter the remote JSON data, except to indicate that infinite
				// scrolling can be used
				params.page = params.page || 1;

				return {
					results: data.items,
					pagination: {
						more: (params.page * 30) < data.total
					}
				};
			},
			cache: true
		},
		escapeMarkup: function (markup) { return markup; }, // let our custom formatter work
		minimumInputLength: 3,
		templateResult: formatTag, // omitted for brevity, see the source of this page
		templateSelection: formatTagSelection // omitted for brevity, see the source of this page
	});

	function formatTag (tag) {
		// Ignore undefine
		if($.type(tag.text)=='undefined') return;

	    var markup = "<div class='select2-result-product clearfix'>" +
	    "<div class='select2-result-tag__meta'>" +
	    "<div class='select2-result-tag__name'>" + tag.text + "</div></div></div>";

	    return markup;
	}

	function formatTagSelection (tag) {
	    return tag.text;
	}
});
</script>
