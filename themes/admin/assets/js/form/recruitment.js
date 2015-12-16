jQuery(function ($) {
    $('#slug').slugify('#title');
    //AutoFill
    $('#title').keyup(function(e) {
        var txtVal = $(this).val();
        $('#heading').val(txtVal);
        $('#recruitment').bootstrapValidator('revalidateField', 'slug').bootstrapValidator('revalidateField', 'heading');
    });
    Mousetrap.bind(['ctrl+s', 'meta+s'], function(e) {
        if (e.preventDefault) {
            e.preventDefault();
        } else {
            // internet explorer
            e.returnValue = false;
        }
        jQuery(function ($) {
            $("#recruitment input:submit").click();
        });
    });
    $('#vacancy_number').inputmask("integer");
    $("#expiration_date").inputmask("d/m/y",{ "placeholder": "dd/mm/yyyy" });
    $(document).ready(function() {
        $('#box-header').scrollToFixed({});
        $('#box-footer').scrollToFixed({
            bottom: 0,
            limit: $('#box-footer').offset().top
        });
        $("#page_id").select2();
        var nowDate = new Date();
        var today = new Date(nowDate.getFullYear(), nowDate.getMonth(), nowDate.getDate(), 0, 0, 0, 0);
        $('#expiration_date').datepicker({
            format: "dd/mm/yyyy",
            autoclose: true,
            startDate: today
        }).on('changeDate', function(e) {
            $('#recruitment').bootstrapValidator('revalidateField', 'expiration_date');
        });
        tinymceIntro.init({
            selector: 'textarea#intro',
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
                    $('#recruitment').bootstrapValidator('revalidateField', 'intro');
                });
            }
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
                    $('#recruitment').bootstrapValidator('revalidateField', 'content');
                });
            }
        });
        $('#recruitment').bootstrapValidator({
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
                intro: {
                    validators: {
                        callback: {
                            callback: function(value, validator, $field) {
                                var text = tinymceIntro.activeEditor.getContent({
                                    format: 'text'
                                });

                                return text.length >= 2;
                            }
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
                },
                page_id: {
                    validators: {
                        notEmpty: {
                        }
                    }
                },
                vacancy_number: {
                    validators: {
                        greaterThan: {
                            value: 1
                        }
                    }
                },
                expiration_date: {
                    validators: {
                        notEmpty: {
                        },
                        date: {
                            format: 'DD/MM/YYYY'
                        }
                    }
                }
            }
        });
    });
});