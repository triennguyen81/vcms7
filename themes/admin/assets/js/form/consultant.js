jQuery(function ($) {
    $('#slug').slugify('#title');
    //AutoFill
    $('#title').keyup(function(e) {
        var txtVal = $(this).val();
        $('#heading').val(txtVal);
        $('#consultant').bootstrapValidator('revalidateField', 'slug').bootstrapValidator('revalidateField', 'heading');
    });
    Mousetrap.bind(['ctrl+s', 'meta+s'], function(e) {
        if (e.preventDefault) {
            e.preventDefault();
        } else {
            // internet explorer
            e.returnValue = false;
        }
        jQuery(function ($) {
            $("#consultant input:submit").click();
        });
    });
    $(document).ready(function() {
        $('#box-header').scrollToFixed({});
        $('#box-footer').scrollToFixed({
            bottom: 0,
            limit: $('#box-footer').offset().top
        });
        $('#page_id').select2();
        $('#consultant').bootstrapValidator({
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
                slug: {
                    validators: {
                        notEmpty: {
                        },
                        remote: {
                            url: url + '/checkSlug/' + id
                        }
                    }
                },
                heading: {
                    validators: {
                        notEmpty: {
                        }
                    }
                },
                education: {
                    validators: {
                        notEmpty: {
                        }
                    }
                },
                page_id: {
                    validators: {
                        notEmpty: {
                        }
                    }
                }
            }
        });
    });
});