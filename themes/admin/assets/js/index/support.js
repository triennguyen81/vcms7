jQuery(function ($) {
    $.fn.editable.defaults.mode = 'popup';
    $('.status').editable({
        source: [
            {value: 1, text: lblShow },
            {value: 0, text: lblHide }
        ]
    });
    $('.order').editable({
        success: function(response, newValue) {
            window.location.reload();
        }
    });
});