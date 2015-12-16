jQuery(function ($) {
    Mousetrap.bind(['ctrl+s', 'meta+s'], function(e) {
        if (e.preventDefault) {
            e.preventDefault();
        } else {
            // internet explorer
            e.returnValue = false;
        }
        jQuery(function ($) {
            $("#support input:submit").click();
        });
    });
    $(document).ready(function() {
        $('#box-footer').scrollToFixed({
            bottom: 0,
            limit: $('#box-footer').offset().top
        });
        $('#support').bootstrapValidator({
            excluded: ':disabled',
            container: 'tooltip',
            feedbackIcons: {
                valid: 'ion-checkmark',
                invalid: 'ion-close',
                validating: 'ion-loop'
            },
            fields: {
                nick: {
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
                }
            }
        });
    });
});