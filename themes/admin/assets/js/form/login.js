$(document).ready(function() {
    $('#login').bootstrapValidator({
        excluded: ':disabled',
        container: 'tooltip',
        feedbackIcons: {
            valid: 'ion-checkmark',
            invalid: 'ion-close',
            validating: 'ion-loop'
        },
        fields: {
            email: {
                validators: {
                    notEmpty: {
                    },
                    emailAddress: {
                    }
                }
            },
            password: {
                validators: {
                    notEmpty: {
                    },
                    stringLength: {
                        min: 6
                    }
                }
            }
        }
    });
});