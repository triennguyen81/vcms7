jQuery(function ($) {
    $(document).ready(function() {
        $("#email").keyup(function(event) {
            var name = $("#email").val();
            name = name.replace(/[`~!#$%^&*()|+\=?;:'",<>\{\}\[\]\\\/]/g, '');
            $("#email").val(name);
        });
        $('#forgot').validate({
            rules: {
                email: {
                    required: true,
                    email: true,
                    minlength: 3,
                    remote: baseURL + '/checkEmail/forgot'
                },
            },
            messages: {
                email: {
                    remote: msgEmail
                }
            },
            onkeyup: false
        });
    });
});