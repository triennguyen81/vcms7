<div id="test">test test test</div>
<script type="text/javascript">
$vsAdmin.initCheckAll('#form_multi_update_cres', '#chkAllCres', '.chkCre');
$('.btn-copy').click(function(){
    var $credentialId = $(this).data('id');
    var $content = $('#information-'+$credentialId).html();
    $vsAdmin.copyToClipboard($content);
});
</script>
