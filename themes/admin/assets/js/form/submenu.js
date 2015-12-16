jQuery(function($) {
    Mousetrap.bind(['ctrl+s', 'meta+s'], function(e) {
        if (e.preventDefault) {
            e.preventDefault();
        } else {
            // internet explorer
            e.returnValue = false;
        }
        jQuery(function($) {
            $("#menu input:submit").click();
        });
    });
    $(document).ready(function() {
        $('#box-header').scrollToFixed({});
        $('#box-footer').scrollToFixed({
            bottom: 0,
            limit: $('#box-footer').offset().top
        });
        $("#page_id").select2();
        $('#page_id').select2().on("change", function(e) {
            $('#name').val($('#page_id').select2('data').text);
        });
        $("#menu").bootstrapValidator({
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
                        notEmpty: {}
                    }
                }
            }
        });
    });
});
