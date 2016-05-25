<script type="text/javascript">
$('.tagElement').click(function() {
    var value = $.trim($('.tagInput').val());
    if(value == '') value = $(this).html();
    else value = value + ", " + $(this).html();
    $('.tagInput').val(value);
});
</script>
