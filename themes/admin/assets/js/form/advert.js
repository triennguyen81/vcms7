jQuery(function ($) {
    Mousetrap.bind(['ctrl+s', 'meta+s'], function(e) {
        if (e.preventDefault) {
            e.preventDefault();
        } else {
            // internet explorer
            e.returnValue = false;
        }
        jQuery(function ($) {
            $("#advert input:submit").click();
        });
    });
    $(document).ready(function() {
        $('#box-header').scrollToFixed({});
        $('#box-footer').scrollToFixed({
            bottom: 0,
            limit: $('#box-footer').offset().top
        });
        $('#width').inputmask("integer");
        $('#height').inputmask("integer");
        $('#advert').bootstrapValidator({
            excluded: ':disabled',
            container: 'tooltip',
            feedbackIcons: {
                valid: 'ion-checkmark',
                invalid: 'ion-close',
                validating: 'ion-loop'
            },
            fields: {
                title: {
                    validators: {
                        notEmpty: {
                        }
                    }
                },
                type: {
                    validators: {
                        notEmpty: {
                        }
                    }
                },
                position: {
                    validators: {
                        notEmpty: {
                        }
                    }
                },
                width: {
                    validators: {
                        integer: {
                        }
                    }
                },
                height: {
                    validators: {
                        integer: {
                        }
                    }
                }
            }
        });
    });
});