jQuery(function($) {
    $(document).ready(function() {
        $("input[name=qty]").on("change", function() {
            this.value = Math.abs(parseInt(this.value, 10) || 1);
        });
        /* ----------- Add Cart ----------- */
        $('.add-cart').click(function() {
            var pid = $(this).attr('product-id');

            // Check quantiy product
            if ($('#product input[name^=qty]').val()) {
                var qty = parseInt($('#product input[name^=qty]').val());
            } else {
                var qty = 1;
            }

            if (qty < 1) {
                growl('Số sản phẩm thêm vào tối thiểu là 1', 'danger', 350);
                return false;
            }

            $.ajax({
                url: baseURL + '/cart/add/' + pid,
                data: {
                    qty: qty,
                },
                cache: false,
                success: function(data) {
                    if (data.length < 1 || data.length > 5) {
                        swal({
                            title: "Thông báo",
                            text: "Không thêm hàng vào giỏ được",
                            type: "error",
                            allowOutsideClick: true,
                            confirmButtonText: "Cool",
                            confirmButtonText: "Đồng ý",
                            confirmButtonColor: "#01aef0",
                        });
                    } else {
                        swal({
                            title: "Thông báo",
                            text: "Hàng đã vào giỏ",
                            type: "success",
                            allowOutsideClick: true,
                            confirmButtonText: "Cool",
                            confirmButtonText: "Đồng ý",
                            confirmButtonColor: "#01aef0",
                        });
                        $('#min-cart .number').html(data);
                        window.location.reload();
                    } // end data.length
                }
            });

            return false;
        });
        /* ----------- Remove product ----------- */
        $('.btn-remove').click(function() {
            var rowId = $(this).attr('data');
            domRowId = $('#row_id_' + rowId);

            $.ajax({
                url: baseURL + '/cart/remove/' + rowId,
                cache: false,
                success: function(data) {
                    if (data.length < 1) {
                        swal({
                            title: "Thông báo",
                            text: "Không thể xóa sản phẩm này",
                            type: "error",
                            allowOutsideClick: true,
                            confirmButtonText: "Cool",
                            confirmButtonText: "Đồng ý",
                            confirmButtonColor: "#01aef0",
                        });
                    } else {
                        swal({
                            title: "Thông báo",
                            text: "Xóa sản phẩm khỏi giỏ hàng thành công",
                            type: "success",
                            allowOutsideClick: true,
                            confirmButtonText: "Cool",
                            confirmButtonText: "Đồng ý",
                            confirmButtonColor: "#01aef0",
                        });
                        domRowId.remove();
                        window.location = baseURL + '/cart';
                    } // end data.length
                }
            });

            return false;
        });

        /* ----------- Update list product ----------- */
        $('.btn-update').click(function() {
            var rowId = $(this).attr('data');
            var domQty = $('#row_id_' + rowId + " input[name^=qty]");
            var qty = domQty.val();

            if (qty < 1) {
                swal({
                    title: "Thông báo",
                    text: "Số sản phẩm cập nhập vào tối thiểu là 1",
                    type: "error",
                    allowOutsideClick: true,
                    confirmButtonText: "Cool",
                    confirmButtonText: "Đồng ý",
                    confirmButtonColor: "#01aef0",
                });
                return false;
            }

            $.ajax({
                url: baseURL + '/cart/update/' + rowId + "/" + qty,
                cache: false,
                success: function(data) {
                    if (data.length < 1) {
                        swal({
                            title: "Thông báo",
                            text: "Cập nhập sản phẩm không thành công",
                            type: "error",
                            allowOutsideClick: true,
                            confirmButtonText: "Cool",
                            confirmButtonText: "Đồng ý",
                            confirmButtonColor: "#01aef0",
                        });
                    } else {
                        swal({
                            title: "Thông báo",
                            text: "Cập nhập sản phẩm thành công",
                            type: "success",
                            allowOutsideClick: true,
                            confirmButtonText: "Cool",
                            confirmButtonText: "Đồng ý",
                            confirmButtonColor: "#01aef0",
                        });
                        window.location = baseURL + '/cart';
                    } // end data.length
                }
            });

            return false;
        });
    });
});
