{# Declare javascript adminCreateCallback function name to process after creating account success #}
<script type='text/javascript'>
$('#modal-admin').on('hide.bs.modal', function ($event) {
    $('#admin-force-change-password').iCheck('check');
    $('#frm-admin').trigger('reset');
});

$('#frm-admin').submit(function($event){
    $event.preventDefault();
});

$('#frm-admin').validate({
    rules: {
        email: {
            required: true,
            email: true
        },
        first_name: {
            required: true
        },
        password: {
            required: true,
            minlength: 6
        },
        confirm_password: {
            equalTo: '#password'
        },
    },
    messages: {
        email: {
            required: '{% lang noedit admin_required_email = 'Bạn chưa nhập vào địa chỉ mail '%}',
            email: '{% lang noedit admin_invalid_email = 'Địa chỉ email không hợp lệ' %}'
        },
        first_name: {
            required: '{% lang noedit admin_required_firstname = 'Bạn chưa nhập vào tên' %}'
        },
        password: {
            required: '{% lang noedit admin_require_password = 'Bạn chưa nhập vào mật khẩu' %}',
            minlength: '{% lang noedit admin_password_length = 'Mật khẩu phải có ít nhất 6 ký tự' %}'
        },
        confirm_password: {
            equalTo: '{% lang noedit admin_password_not_match = 'Mật khẩu không trùng khớp' %}'
        }
    },
    submitHandler: function(form) {
        var $url = $('#frm-admin').attr('action');
        $vsAdmin.post($url, {
            data: $('#frm-admin').serialize(),
            success: function($response) {
                $vsSystem.call('adminCreateCallback',$response);
            },
            fail: function($response) {
                $('#admin-modal-error-message').html($response.message);
                $('#admin-modal-error').show('slow');
            }
        })
    }
});
</script>
