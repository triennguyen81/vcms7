<script type="text/javascript">
var rteHeight = 150;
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

// Process call when delete a tracking product in warehouse
var deleteAchieve = function($data) {
    $vsAdmin.post($data.url, {
        data: {
            achieve_id: $data.id
        },
        success: function($response) {
            var $row = $data.object.parents('tr');
            $row.remove();
            $vsAdmin.resetNumber('.seo-achieve-no');
        },
        fail: function($response) {
            var $message = $('<span class="text-red"/>');
            $message.text($response.message);
            $input.parent('td:nth-child(2)').append($message);
        }
    });
};

$('body').on('click', '.seo-achieve-btn-delete', function() {
    var $row = $(this).parents('tr');
    $row.remove();
    $vsAdmin.resetNumber('.seo-achieve-no');
});

$('body').on('click', '.seo-achieve-btn-add', function(){
    var $row = $(this).parents('tr');
    var $newRow = $row.clone();
    // Make select function for select product
    $newRow.find('input').each(function(){
        $(this).val('');
    });

    $(this).parents('tbody').append($newRow);

    // Change plus button to delete button
    $(this).replaceWith($('<button title="{% lang seoservice_btn_delete_keyword_title = 'Xoá sản từ khoá này' %}" type="button" class="seo-achieve-btn-delete btn btn-danger"><i class="fa fa-close"></i></button>'));
    $vsAdmin.resetNumber('.seo-achieve-no');
});
</script>
