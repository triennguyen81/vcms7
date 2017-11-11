{% include 'partials/ajax.modal.tpl' %}
<script type="text/javascript">
$vsAdmin.initCheckAll('#form_multi_update_cres', '#chkAllCres', '.chkCre');
$('.btn-copy').click(function(){
    var $credentialId = $(this).data('id');
    var $content = $($(this).data('target')).html();
    $vsAdmin.copyToClipboard($content);
    $(this).addClass('tooltipped').addClass('tooltipped-s');
});
</script>
