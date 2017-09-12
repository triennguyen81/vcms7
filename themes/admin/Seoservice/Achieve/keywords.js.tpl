<script type="text/javascript">
$('body').on('click','.seoservice-achieve-keyword-btn-add', function(){
    var $row = $(this).parents('tr');
    var $newRow = $row.clone();
    // Make select function for select product
    $newRow.find('input').each(function(){
        $(this).val('');
    });

    $(this).parents('tbody').append($newRow);

    $vsAdmin.resetNumber('.seoservice-achieve-keyword-no');
});
</script>
