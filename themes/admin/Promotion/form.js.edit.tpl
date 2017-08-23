{% if promotion.typeEntity.getType != constant("VSPromotionCouponCodeType::MULTI_CODE") %}
<script type="text/javascript">
$('#coupon-code-limit').change(function() {
    var $url = "{{ MODULE_URL }}changecouponcodelimit";
    $.post($url, { couponCodeId: $(this).data('coupon-code-id'), limit: $(this).val() })
    .done(function(data){
        if(data.status == false) notie.alert(3, data.message, 3);
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus, 3 );
    });
});
</script>
{% else %}
{% include 'partials/editable.tpl' %}
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datatables/jquery.dataTables.min.js" type="text/javascript"></script>
{#<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datatables/dataTables.bootstrap.min.js" type="text/javascript"></script>#}
<script type="text/javascript">
$(document).ready(function() {
    $('#couponCodeTable').DataTable( {
        // "lengthMenu": [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
        'language': {
            "emptyTable":     "Không có dữ liệu",
            "info":           "Hiển thị từ _START_ đến _END_ của _TOTAL_ mã",
            "infoEmpty":      "Đang hiển thị từ 0 đến 0 của 0 mã",
            "infoFiltered":   "(kết quả lọc từ tất cả _MAX_ mã)",
            "infoPostFix":    "",
            "thousands":      ",",
            "lengthMenu":     "Hiển thị _MENU_ mã",
            "loadingRecords": "Đang tải...",
            "processing":     "Đang thực hiện...",
            "search":         "Tìm kiếm:",
            "zeroRecords":    "Không có mã nào phù hợp",
            "paginate": {
                "first":      "Trang đầu",
                "last":       "Trang cuối",
                "next":       "Tiếp theo",
                "previous":   "Trước đó"
            },
        },
        'order': []
    });

    $('#couponCodeTable select[name="collaborators"]').change(function() {
    	$.post('{{ MODULE_URL }}changeCouponCodeCollaborator', {
    		ccid: $(this).data('id'),
    		coid: $(this).val()
    	})
	    .done(function(data){
	        if(data.status == false) notie.alert(3, data.message, 3);
	        else notie.alert(1, data.message, 3);
	    })
	    .fail(function( jqXHR, textStatus ) {
	        notie.alert(3, "Request failed: " + textStatus, 3 );
	    });
    });
});
</script>
{% endif %}