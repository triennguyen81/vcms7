<table class="formula-template">
    <tr>
        <td><input type="text" class="tpl-value form-control" value="0"></td>
        <td colspan="2"><input type="number" class="tpl-point form-control" value="0"></td>
    </tr>
</table>
<script>
$('.btn-plus').click(function() {
    var $key = $(this).data('key');
    var $length = $(this).data('length');
    var $html = $('.formula-template').find('tr').clone();
    $html.find('.tpl-value').attr('name',$key+'[values]['+$length+']');
    $html.find('.tpl-point').attr('name',$key+'[points]['+$length+']');
    
    $('.'+$key+'-body').append($html);
    $(this).data('length', $length + 1);
});

$('.btn-remove').click(function(){
    console.log($(this).parentsUntil('tr'));
    $(this).parentsUntil('tbody').remove();
});
</script>