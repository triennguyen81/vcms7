jQuery(function ($) {
    $('#slug').slugify('#title');
    //AutoFill
    $('#title').keyup(function(e) {
        var txtVal = $(this).val();
        $('#heading').val(txtVal);
        $('#page').bootstrapValidator('revalidateField', 'slug').bootstrapValidator('revalidateField', 'heading');
    });
    Mousetrap.bind(['ctrl+s', 'meta+s'], function(e) {
        if (e.preventDefault) {
            e.preventDefault();
        } else {
            // internet explorer
            e.returnValue = false;
        }
        jQuery(function ($) {
            $("#page input:submit").click();
        });
    });
    $(document).ready(function() {
        $('#box-header').scrollToFixed({});
        $('#box-footer').scrollToFixed({
            bottom: 0,
            limit: $('#box-footer').offset().top
        });
        tinymce.init({
            selector: 'textarea#content',
            height: '500',
            plugins: [
                'advlist autolink link image lists charmap print preview hr anchor pagebreak',
                'searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking',
                'save table contextmenu directionality emoticons template paste textcolor responsivefilemanager'
            ],
            toolbar: 'styleselect | fontselect | fontsizeselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | responsivefilemanager link unlink image media | print preview fullpage | forecolor backcolor',
            toolbar_items_size: 'small',
            image_advtab: true,
            external_filemanager_path: external_filemanager_path,
            filemanager_access_key: "LTT2y7K8eDg0Xsh",
            filemanager_title: 'Upload',
            relative_urls: false,
            convert_urls : false,
            setup: function(editor) {
                editor.on('keyup', function(e) {
                    $('#page').bootstrapValidator('revalidateField', 'content');
                });
            }
        });
        $('#page').bootstrapValidator({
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
                content: {
                    validators: {
                        callback: {
                            callback: function(value, validator, $field) {
                                var text = tinymce.activeEditor.getContent({
                                    format: 'text'
                                });

                                return text.length >= 2;
                            }
                        }
                    }
                }
            }
        });
    });
});