{% include 'Profile/form.select.js.tpl' %}
{% include 'File/Input/container.js.tpl' %}
<script src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js" type="text/javascript"></script>
<script>
$("#sticker").sticky({topSpacing: 60, zIndex: 999});
$("#frm-admin").validate({
    rules: {
        email: {
            required: true,
            email: true
        },
        first_name: {
            required: true
        },
        {% if not admin.getId %}
        password: {
            required: true,
            minlength: 6
        },
        confirm_password: {
            equalTo: "#password"
        },
        {% else %}
        password: {
            minlength: 6
        },
        confirm_password: {
            equalTo: "#password"
        },
        {% endif %}
    },
    messages: {
        email: {
            required: "{% lang noedit admin_required_email = 'Bạn chưa nhập vào địa chỉ mail ' %}",
            email: "{% lang noedit admin_invalid_email = 'Địa chỉ email không hợp lệ' %}"
        },
        first_name: {
            required: "{% lang noedit admin_required_firstname = 'Bạn chưa nhập vào tên' %}"
        },
        password: {
            required: "{% lang noedit admin_require_password = 'Bạn chưa nhập vào mật khẩu' %}",
            minlength: "{% lang noedit admin_password_length = 'Mật khẩu phải có ít nhất 6 ký tự' %}"
        },
        confirm_password: {
            equalTo: "{% lang noedit admin_password_not_match = 'Mật khẩu không trùng khớp' %}"
        }
    }
});
</script>
