<script type="text/javascript">
/** Filter functions **/
$('#no-filter').on('ifChecked', function(e){
    $('#attribute-filter').hide('slow');
});

$('#in-filter').on('ifChecked', function(e){
    $('#attribute-filter').show('slow');
});
$('#attribute-filter-items').on('click','.btn-add',function(){
    var $row = $(this).parents('tr');
    var $newRow = $row.clone()
    $newRow.filter('input').val('');

    var $btnDelete = $('<button type="button" class="btn-add btn btn-danger"><i class="fa fa-close"></i> Xoá</button>')
    $row.children(':last-child').html($btnDelete);

    $('#attribute-filter-items').append($newRow);
    var $count = 1;
    $('#attribute-filter-items').children('tr').each(function(){
        $(this).children(':first-child').text($count);
        $count++;
    });

});
</script>
