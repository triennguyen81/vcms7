<script type="text/javascript">
$(document).ready(function(){
    $vsAdmin.selectSearch({
        container: $('.hreflang-select-object'),
        url: '{{ BASE_URL }}article/suggest'
    });
});

$('.hreflang-select-autosave').change(function(){
    console.log('changed');
});
</script>
