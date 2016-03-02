jQuery(function ($) {
    $(document).ready(function() {
        $("#email").keyup(function(event) {
            var name = $("#email").val();
            name = name.replace(/[`~!#$%^&*()|+\=?;:'",<>\{\}\[\]\\\/]/g, '');
            $("#email").val(name);
        });
        $('#login').validate({
            rules: {
                email: {
                    required: true,
                    email: true
                },
                password:{
                    required: true,
                    minlength: 6
                },
            }
        });
    });
});