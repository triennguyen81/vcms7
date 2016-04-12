<!-- Tinymce -->
<script src="{{ VENDOR_THEME_URL }}tinymce/tinymce.min.js"></script>
<script type="text/javascript">
if(typeof rteHeight === 'undefined') { var rteHeight = 500; }
tinymce.init({
    selector: 'textarea.vcms-rte',
    height: rteHeight,
    plugins: [
        'advlist autolink link image lists charmap print preview hr anchor pagebreak',
        'searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking',
        'save table contextmenu directionality emoticons template paste textcolor'
    ],
    toolbar: 'styleselect | fontselect | fontsizeselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent code | link unlink image media | print preview fullpage | forecolor backcolor | save',
    toolbar_items_size: 'small',
    image_advtab: true,
    /*external_filemanager_path: rteExternalFileManagerPath,
    filemanager_access_key: "LTT2y7K8eDg0Xsh",
    filemanager_title: 'Upload',*/
    relative_urls: false,
    convert_urls : false,
    image_dimensions: true,
    content_css: [
        '{{ BASE_URL|replace({'http:':''}) }}themes/{% setting global_public_theme = "public" %}/assets/css/font.css'
        // '//fast.fonts.net/cssapi/e6dc9b99-64fe-4292-ad98-6974f93cd2a2.css',
        // '//www.tinymce.com/css/codepen.min.css'
    ],
    file_browser_callback: function(field_name, url, type, win) {
        tinyMCE.activeEditor.windowManager.open({
            file : '{{ REQUEST.r }}file/index/&call-from=rte',
            title : 'VS File Browser',
            width : 1000,  // Your dimensions may differ - toy around with them!
            height : 600,
            resizable : "yes",
            inline : "yes",  // This parameter only has an effect if you use the inlinepopups plugin!
            close_previous : "no",
            popup_css : false // Disable TinyMCE's default popup CSS,
        }, {
            window : win,
            input : field_name
        });
    }
});
</script>
