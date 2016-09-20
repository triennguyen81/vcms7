<script type="text/javascript">
var count = 1;
$('#bundle-add-option').click(function(){
    var html = $('#bundle-option-template').clone();
    html.attr('id','bundle-option-'+count).toggle();

    // Make iCheck
    html.find('input.option-require').iCheck({
        checkboxClass: 'icheckbox_minimal-blue',
        radioClass: 'iradio_minimal-blue'
    });

    var btnAddProduct = html.find('.add-product');
    var url = btnAddProduct.data('url')+"/"+count;
    btnAddProduct.data('url',url);

    $('#product_bundle').append(html);
    count++;
});
$('#product_bundle').on('click','.remove-item',function(){
    console.log($(this));
});

// Remove a bundle option
$('#product_bundle').on('click','.remove-option',function() {
    $(this).parents('.bundle-option').remove();
});
</script>
