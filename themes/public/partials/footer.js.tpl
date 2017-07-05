<script src="{{ PUBLIC_ASSETS_URL }}js/jquery.min.js" type="text/javascript"></script>
<script src="{{ VENDOR_THEME_URL }}AdminLTE/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
<script src="{{ VENDOR_THEME_URL }}sweetalert/dist/sweetalert.min.js" type="text/javascript"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/jquery.magnific-popup.js" type="text/javascript"></script>
<script src="{{ PUBLIC_ASSETS_URL }}js/smartmenus/jquery.smartmenus.min.js" type="text/javascript"></script>
<script type="text/javascript">
$(document).ready(function() {
    $('.popup-with-zoom-anim').magnificPopup({
        type: 'inline',
        fixedContentPos: false,
        fixedBgPos: true,
        overflowY: 'auto',
        closeBtnInside: true,
        preloader: false,
        midClick: true,
        removalDelay: 300,
        mainClass: 'my-mfp-zoom-in'
    });

    $('#main-menu').smartmenus();

    $('.add-cart').click(function(e){
        e.preventDefault();

        var productId = $(this).data('productId');

        var request = $.ajax({
            url: "{{ BASE_URL }}cart/add/" + productId,
            data: {
                ajax : 1
            }
        });

        request.done(function(data) {
            if (data.error_msg == '') {
                if (data.success_msg != '') {
                    $('#count-cart').html(data.count);
                    swal('{% lang global_success = "Thành công" %}', data.success_msg, 'success');
                }
            } else {
                swal('{% lang global_error = "Lỗi" %}', data.error_msg, 'error');
            }
        });

        request.fail(function( jqXHR, textStatus ) {
            swal('{% lang global_error = "Lỗi" %}', "Request failed: " + textStatus, 'error');
        });
    });
});
</script>