<script type="text/javascript">
function setStatus(itemId, status, suffix) {
    var url = '{{ MODULE_URL }}' + status;
    if(typeof suffix !== 'undefined') url += suffix;
    $.get(url,{ item_id: itemId })
    .done(function(data) {
        if(data == 'true') {
            var html = '';
            var msg = '';
            if(status=='disable') {
                msg = '{{ LANG.t('global_disable_success',"Trạng thái được bật thành công") }}';
                html = '<a href="javascript:setStatus('+itemId+',\'enable\')" title="{{ LANG.t('global_btn_disable',"Trạng thái đang tắt, bấm vào đây để BẬT") }}"><i class="fa fa-2x fa-toggle-off"></i></a>';
            }
            else {
                msg = '{{ LANG.t('global_enable_success',"Trạng thái được tắt thành công") }}';
                html = '<a href="javascript:setStatus('+itemId+',\'disable\')" title="{{ LANG.t('global_btn_active',"Trạng thái đang bật, bấm vào đây để TẮT") }}"><i class="fa fa-2x fa-toggle-on"></i></a>';
            }
            notie.alert(1,msg,3);
            $('#td-'+itemId).html(html);
        }
        else {
            notie.alert(3,data,3);
        }
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
}
</script>
