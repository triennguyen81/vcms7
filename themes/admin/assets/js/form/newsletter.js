jQuery(function ($) {
    //AutoFill
    $('#title').keyup(function(e) {
        var txtVal = $(this).val();
        $('#heading').val(txtVal);
        $('#newsletter').bootstrapValidator('revalidateField', 'slug').bootstrapValidator('revalidateField', 'heading');
    });
    Mousetrap.bind(['ctrl+s', 'meta+s'], function(e) {
        if (e.preventDefault) {
            e.preventDefault();
        } else {
            // internet explorer
            e.returnValue = false;
        }
        jQuery(function ($) {
            $("#newsletter input:submit").click();
        });
    });
    $(document).ready(function() {
        $('#box-header').scrollToFixed({});
        $('#box-footer').scrollToFixed({
            bottom: 0,
            limit: $('#box-footer').offset().top
        });
        $('#menu_id').select2();
        $('#newsletter').bootstrapValidator({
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
                }
            }
        });
    });
});