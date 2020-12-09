<script>
/**
 * Action called when click on add new row for sharing.
 */
$('body').on('click','.faqs-btn-add',function(){
    var $defer = $.Deferred();
    var $selector = $(this);
    var $question = null;
    var $answer = null;

    $defer.done(function(){
        var $row = $selector.parents('tr');
        var $newRow = $row.clone();
        // Make select function for select user
        $newRow.find('.faqs-question').each(function(){
            var $select = $(this).clone();
            $(this).parent().html($select);
            $question = $select;
        });
        $newRow.find('.faqs-answer').each(function(){
            var $select = $(this).clone();
            $(this).parent().html($select);
            $answer = $select;
        });
        $selector.parents('tbody').append($newRow);
    }).done(function(){
        $question.attr('placeholder','nhập câu hỏi').val("").blur();
        $answer.attr('placeholder','nhập câu trả lời').val("").blur();
    });

    $defer.resolve();

    // Change plus button to delete button
    $(this).replaceWith($('<button title="{% lang faqs_question_btn_delete_title = 'Xoá câu hỏi này' %}" type="button" class="faqs-question-btn-delete btn btn-danger"><i class="fa fa-close"></i></button>'));
    $vsAdmin.resetNumber('.question-no');
});
$('body').on('click','.faqs-question-btn-delete', function() {
    var $btnDelete = $(this);
    if (confirm('Bạn chắc chắn muốn xóa')) {
        $vsAdmin.post('{{ MODULE_URL }}deletequestion', {
        data: { questionId: $(this).data('id') },
        success: function($response) {
            $btnDelete.parents('tr').remove();
        },
        fail: function($response) {
            $vsAdmin.showError($response.message);
        }
        });
        $vsAdmin.resetNumber('.question-no');
    }
    else{
        return false;
    }
    
});
</script>
