<script type="text/javascript">
$('#btn-create-configurable').click(function(){
    var $valid = true;
    if($('#products_title').val()=='') {
        $valid = false;
    }

    if($('#products_sku').val()=='') {
        $valid = false;
    }

    if($valid === false) {
        $('#tab-product-info').tab('show');
        $('#products_title').valid();
        $('#products_sku').valid();
        return false;
    }

    $(this).data('params','&title='+$('#products_title').val()+'&sku='+$('#products_sku').val());
});
</script>
