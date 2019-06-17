<script>
$vsAdmin.initSelect();
$('.booking-status').change(function() {
    $vsAdmin.post('{{ MODULE_URL }}updatebookingstatus', {
        data: { booking_id: {{ booking.getId }}, status: $(this).val() },
        success: function($response) {},
        fail: function($response) {}
    });
});
// if(typeof rteHeight === 'undefined') { var rteHeight = 300; }
tinymce.init({
    menubar: {{ SETTING.s(REQUEST.vs(0)~'_rte_use_menubar', 1)?'true':'false' }},
    fontsize_formats: '{{ SETTING.s(REQUEST.vs(0) ~ '_rte_fontsize_formats', '8pt 10pt 11pt 12pt 14pt 18pt 24pt 36pt') }}',
    selector: 'textarea.reply-content',
    // height: rteHeight, // Make height dynamic using style
    plugins: [
        'advlist autolink link image lists charmap print preview hr anchor pagebreak',
        'searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking',
        'save table contextmenu directionality emoticons template paste textcolor colorpicker'
    ],
    toolbar: 'styleselect | fontselect | fontsizeselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent code | link unlink image media | print preview fullpage | forecolor backcolor | save',
    toolbar_items_size: 'small',
    image_advtab: true,
    document_base_url: '{{ ROOT_URL }}',
    relative_urls: {{ SETTING.s(REQUEST.vs(0) ~ '_rte_relative_urls', 1) ? 'true' : 'false' }},
    remove_script_host: false,
    image_dimensions: true,
    paste_word_valid_elements:'b,i,font,h1,h2,h3,h4,h5,strong,u,em,p,span',
    paste_retain_style_properties:'all',
    entity_encoding: 'raw',
    {% if SETTING.s('article_content_css','') is not empty %}
    content_css: [
        '{{ SETTING.s('article_content_css','') }}'
    ],{% endif %}
    file_browser_callback: function(field_name, url, type, win) {
        tinyMCE.activeEditor.windowManager.open({
            file : '{{ BASE_URL }}file/browser&return=url&callback=rteSetFileURL',
            title : 'VS File Browser',
            width : 1000,  // Your dimensions may differ - toy around with them!
            height : 600,
            resizable : 'yes',
            inline : 'yes',  // This parameter only has an effect if you use the inlinepopups plugin!
            close_previous : 'no',
            popup_css : false // Disable TinyMCE's default popup CSS,
        }, {
            window : win,
            input : field_name
        });
    },
    setup: function (ed) {
        ed.on('change', function(args) {
            if (typeof rteChange !== 'undefined' && $.isFunction(rteChange)) {
                rteChange(args.target);
            }
        });
    },
    link_list: function(success) {
        success([
           {title: 'My page 1', value: 'https://www.tinymce.com'},
           {title: 'My page 2', value: 'https://www.ephox.com'}
        ]);
    },
    rel_list: [
        {title: 'None', value: ''},
        {title: 'Nofollow', value: 'nofollow'},
        {title: 'Author', value: 'author'},
        {title: 'Alternate', value: 'alternate'},
        {title: 'External', value: 'external'}
    ]
});
/**
 * Callback when VS File Browser selected file.
 * @param  {String} $url
 */
var rteSetFileURL = function($url) {
    var $dialogArguments = tinymce.activeEditor.windowManager.getParams();
    $dialogArguments.window.$('#' + $dialogArguments.input).val($url);
    tinymce.activeEditor.windowManager.close();
}
</script>
