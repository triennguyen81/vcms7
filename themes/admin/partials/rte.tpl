<!-- Tinymce -->
<script src="{{ VENDOR_THEME_URL }}tinymce/tinymce.min.js"></script>
<script type="text/javascript">
if(typeof rteHeight === 'undefined') { var rteHeight = 500; }
tinymce.init({
    selector: 'textarea.vcms_tinymce',
    height: rteHeight,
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
    content_css: [
        '//fast.fonts.net/cssapi/e6dc9b99-64fe-4292-ad98-6974f93cd2a2.css',
        '//www.tinymce.com/css/codepen.min.css'
    ]
});
</script>