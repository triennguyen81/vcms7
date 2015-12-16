jQuery(function ($) {
    $(document).ready(function() {
        $('#box-header').scrollToFixed({});
        $('#box-footer').scrollToFixed({
            bottom: 0,
            limit: $('#box-footer').offset().top
        });
        $('#contact').bootstrapValidator({
            excluded: ':disabled',
            container: 'tooltip',
            feedbackIcons: {
                valid: 'ion-checkmark',
                invalid: 'ion-close',
                validating: 'ion-loop'
            },
            fields: {
                name: {
                    validators: {
                        notEmpty: {
                        }
                    }
                },
                email: {
                    validators: {
                        emailAddress: {
                        }
                    }
                },
                phone: {
                    validators: {
                        notEmpty: {
                        }
                    }
                }
            }
        });
    });
});