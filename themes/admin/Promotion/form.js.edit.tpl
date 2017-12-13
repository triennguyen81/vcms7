{% if promotion.typeEntity.getType != constant("VSPromotionCouponCodeType::MULTI_CODE") %}
<script type="text/javascript">
$('#coupon-code-limit').change(function() {
    var ccid = $(this).data('coupon-code-id');

    if (ccid > 0) {
        var $url = "{{ MODULE_URL }}changecouponcodelimit";
        $.post($url, { couponCodeId: ccid, limit: $(this).val() })
        .done(function(data){
            if(data.status == false) notie.alert(3, data.message, 3);
        })
        .fail(function( jqXHR, textStatus ) {
            notie.alert(3, "Request failed: " + textStatus, 3 );
        });
    }
});
</script>
{% else %}
{% include 'partials/editable.tpl' %}
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datatables/jquery.dataTables.min.js" type="text/javascript"></script>
{#<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datatables/dataTables.bootstrap.min.js" type="text/javascript"></script>#}
<script type="text/javascript">
$(document).ready(function() {
    $('.select_collaborator').select2({
        ajax: {
            url: '{{ MODULE_URL }}findFreeCollaborator',
            dataType: 'json',
            method: 'post',
            data: function (params) {
                return {
                    // name: params.term, // search term
                    promotionId: {{ promotion.getId }},
                    ccid: $(this).data('id')
                };
            },
            cache: true,
            processResults: function (data, params) {
                return {
                    results: data.items
                };
            }
        },
        // minimumInputLength: 3
        minimumResultsForSearch: Infinity
    });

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
});

$('#couponCodeTable select[name="collaborators"]').change(function() {
    var ccid = $(this).data('id');
    var coid = $(this).val();
    $.post('{{ MODULE_URL }}changeCouponCodeCollaborator', {
        ccid: ccid,
        coid: coid
    })
    .done(function(data){
        if(data.status == false) notie.alert(3, data.message, 3);
        else {
            $('#collaborator_' + ccid).text(data.name);
            notie.alert(1, data.message, 3);
        }
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus, 3 );
    });
});
</script>
{% endif %}
<script type="text/javascript">
initPromotionProducts();
function initPromotionProducts() {
    if (($("#promotion-type").val() != {{ constant("VSPromotionType::QUANTITY") }} && 
    $("#promotion-type").val() != {{ constant("VSPromotionType::PRODUCT_GROUP") }}) || 
        $('#quantity-type').val() == {{ constant("VSPromotionQuantityType::EACH") }}) {
        $('#product-list .select').toggle(false);
    }

    if ($("#promotion-type").val() != {{ constant("VSPromotionType::PRODUCT_GROUP") }}) {
        $('#product-list .quantity').toggle(false);
    }
}
</script>