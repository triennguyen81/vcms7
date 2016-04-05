<script type="text/javascript">
$('.tagElement').on("click",function() {
    var value = $('.tagInput').val() + ", " +$(this).html();
    $('.tagInput').val(value);
});
</script>
