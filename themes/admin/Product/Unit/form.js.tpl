<script type="text/javascript">
var $productSearchData = {
    container: $('.select-product'),
    url: '{{ BASE_URL }}product/suggest',
    // ignoreIds: '{% for target in pos.targets %}{{ target.getProductId }}{% if not loop.last %},{% endif %}{% endfor %}'
}

$(document).ready(function(){
    $vsAdmin.selectSearch($productSearchData);
});

$('body').on('click','.btn-add-exchange',function(){
    $quantity = $('.unit-quantity').last().clone();
    $exchange = $('.unit-exchange-to').last().clone();
    $(this).parent().before($quantity);
    $(this).parent().before($exchange);
});
</script>
