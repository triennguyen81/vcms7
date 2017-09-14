<script type="text/javascript">
$('.seo-position-autosave').change(function() {
    var $achieveId = $(this).data('id');
    var $url = "{{ MODULE_URL }}achieve/saveposition";

    $vsAdmin.post($url, {
        data: { achieve_id: $achieveId, position: $(this).val() },
        success: function() {},
        fail: function($response) {
            notie.alert(3, $response.message, 3);
        }
    })
});

$('.seo-keyword-autosave').change(function() {
    var $keywordId = $(this).data('id');
    var $url = "{{ MODULE_URL }}keyword/save";

    $vsAdmin.post($url, {
        data: { keyword_id: $keywordId, keyword: $(this).val() },
        success: function() {},
        fail: function($response) {
            notie.alert(3, $response.message, 3);
        }
    })
});

$('body').on('click','.seo-achieve-btn-add', function(){
    var $row = $(this).parents('tr');
    var $newRow = $row.clone();
    // Make select function for select product
    $newRow.find('input').each(function(){
        $(this).val('');
    });

    $(this).parents('tbody').append($newRow);

    $vsAdmin.resetNumber('.seo-achieve-no');
});
</script>
