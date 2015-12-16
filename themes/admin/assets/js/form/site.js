jQuery(function ($) {
    Mousetrap.bind(['ctrl+s', 'meta+s'], function(e) {
        if (e.preventDefault) {
            e.preventDefault();
        } else {
            // internet explorer
            e.returnValue = false;
        }
        jQuery(function ($) {
            $("#site input:submit").click();
        });
    });
    $(document).ready(function() {
        $('#box-footer').scrollToFixed({
            bottom: 0,
            limit: $('#box-footer').offset().top
        });
        $('#site').bootstrapValidator({
            excluded: ':disabled',
            container: 'tooltip',
            feedbackIcons: {
                valid: 'ion-checkmark',
                invalid: 'ion-close',
                validating: 'ion-loop'
            },
            fields: {
                SITE_NAME: {
                    validators: {
                        notEmpty: {
                        }
                    }
                },
                FB_URL: {
                    validators: {
                        uri: {
                        }
                    }
                },
                TWITTER_URL: {
                    validators: {
                        uri: {
                        }
                    }
                },
                GPLUS_URL: {
                    validators: {
                        uri: {
                        }
                    }
                },
                YOUTUBE_URL: {
                    validators: {
                        uri: {
                        }
                    }
                }
            }
        });
    });
});