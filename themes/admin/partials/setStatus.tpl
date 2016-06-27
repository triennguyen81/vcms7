<script type="text/javascript">
function setStatus(itemId, status, suffix) {
    blockPage();

    var url = '{{ MODULE_URL }}' + status;
    if(typeof suffix !== 'undefined') url += suffix;
    $.get(url,{ item_id: itemId })
    .done(function(data) {
        var html = '';
        var msg = '';

        data = JSON.parse(data);

        if (data['error_msg'] == '') {
            if(status == 'disable') {
                msg = '{{ LANG.t('global_disable_success',"Chuyển sang trạng thái vô hiệu hóa thành công") }}';
                html = '<a href="javascript:setStatus(' + itemId + ',\'enable\')" title="{{ LANG.t('global_btn_disable',"Đang ở trạng thái vô hiệu hóa, bấm vào đây để kích hoạt") }}"><i class="fa fa-2x fa-toggle-off"></i></a>';
            } else {
                msg = '{{ LANG.t('global_enable_success',"Chuyển sang trạng thái kích hoạt thành công") }}';
                html = '<a href="javascript:setStatus(' + itemId + ',\'disable\')" title="{{ LANG.t('global_btn_enable',"Đang ở trạng thái kích hoạt, bấm vào đây để vô hiệu hóa") }}"><i class="fa fa-2x fa-toggle-on"></i></a>';
            }

            notie.alert(1,msg,3);
            $('#td-'+itemId).html(html);
        } else {
            notie.alert(3, data['error_msg'], 3);
        }
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });

    unBlockPage();
}
</script>
