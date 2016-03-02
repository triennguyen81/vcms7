jQuery(function ($) {
    $(document).ready(function() {
        $("#email").keyup(function(event) {
            var email = $("#email").val();
            email = email.replace(/[`~!#$%^&*()|+\=?;:'",<>\{\}\[\]\\\/]/g, '');
            $("#email").val(email);
        });
        $('#newsletter').validate({
            rules: {
                email: {
                    required: true,
                    email: true,
                    minlength: 3
                },
            },
            onkeyup: false
        });
    });
});