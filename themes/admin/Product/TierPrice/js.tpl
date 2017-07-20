<script type="text/javascript">
$('body').on('click','.remove-price',function(){
    var $html = $(this).parent().parent();
    
    var id=$(this).data('id');
    var url = '{{ MODULE_URL }}DeleteTierPrice';

    $.post(url,{id: id})
    .done(function(data){
        if(data.status == true) {
            // notie.alert(3, data.message, 3);
            $html.remove();
        }
    })
    .fail(function(jqXHR, textStatus) {
        notie.alert(3, "Request failed: " + textStatus, 3);
    });

    // $.ajax({
    //     url: url,
    //     type: 'POST',
    //     data: {id:id},
    //     success:function(result){
    //         if(result.status == true) {
    //             notie.alert(3, data.message, 3);
    //             $html.remove();
    //         } 
    //     }
    //     .fail(function(jqXHR, textStatus) {
    //         notie.alert(3, "Request failed: " + textStatus, 3);
    //     });
    // });
});

$('body').on('click','.more-price',function(){
    var $html = $('#tier-price-container .row:last-child').clone();
    $html.find('.vsnumber').autoNumeric('init');
    $('#tier-price-container').append($html);
    $(this).remove();
});
$('.tier-autosave').change(function(){
    var $id = $(this).data('id');
    var $type = $(this).data('type');
    var $value = $(this).autoNumeric('get');
    var $url = "{{ MODULE_URL }}tierupdate";
    $.post($url,{id: $id, type: $type, value: $value })
    .done(function(data){
        if(data.status == false) {
            notie.alert(3, data.message, 3);
        }
    })
    .fail(function(jqXHR, textStatus) {
        notie.alert(3, "Request failed: " + textStatus, 3);
    });
});
</script>
