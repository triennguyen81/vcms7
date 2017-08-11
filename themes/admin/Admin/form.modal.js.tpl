{# Declear javascript $adminQuickCreateCallback function name to process after creating account success #}
<script type='text/javascript'>
$('#frm-admin').submit(function(e){
    e.preventDefault();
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
        $.post($url, $('#frm-admin').serialize())
        .done(function(data) {
            if(false == data.status) {
                $('#admin-modal-error-message').html(data.message);
                $('#admin-modal-error').show('slow');
            }
            else {
                if(typeof $adminQuickCreateCallback !== 'undefined') {
                    $adminQuickCreateCallback(data);
                }
            }
        })
        .fail(function( jqXHR, textStatus ) {
            $('#admin-modal-error-message').html(data.message);
            $('#admin-modal-error').show('slow');
        });
    }
});
</script>
