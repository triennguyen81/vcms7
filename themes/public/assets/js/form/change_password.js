jQuery(function ($) {
    $(document).ready(function() {
        $('#change').validate({
            rules: {
                oldPassword: {
                    required: true,
                    minlength: 6
                },
                newPassword: {
                    required: true,
                    minlength: 6
                },
                newPasswordConfirmation: {
                    required: true,
                    minlength: 6,
                    equalTo: "#newPassword"
                },
            },
            onkeyup: false
        });
    });
});