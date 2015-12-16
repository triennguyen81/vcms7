jQuery(function ($) {
    tinymce.init({
        selector: 'textarea#content',
        height: '500',
        plugins: [
            'advlist autolink link image lists charmap print preview hr anchor pagebreak',
            'searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking',
            'save table contextmenu directionality emoticons template paste textcolor responsivefilemanager'
        ],
        toolbar: 'styleselect | fontselect | fontsizeselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent code | responsivefilemanager link unlink image media | print preview fullpage | forecolor backcolor',
        toolbar_items_size: 'small',
        image_advtab: true,
        external_filemanager_path: external_filemanager_path,
        filemanager_access_key: "LTT2y7K8eDg0Xsh",
        filemanager_title: 'Upload',
        relative_urls: false,
        convert_urls : false,
        image_dimensions: true,
    });
    tinymce.init({
        selector: 'textarea.vscms_tinymce',
        height: '300',
        plugins: [
            'advlist autolink link image lists charmap print preview hr anchor pagebreak',
            'searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking',
            'save table contextmenu directionality emoticons template paste textcolor responsivefilemanager'
        ],
        toolbar: 'styleselect | fontselect | fontsizeselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent code | responsivefilemanager link unlink image media | print preview fullpage | forecolor backcolor',
        toolbar_items_size: 'small',
        image_advtab: true,
        external_filemanager_path: external_filemanager_path,
        filemanager_access_key: "LTT2y7K8eDg0Xsh",
        filemanager_title: 'Upload',
        relative_urls: false,
        convert_urls : false
    });
});