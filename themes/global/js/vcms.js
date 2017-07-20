/**
 * This file need to use together with jquery.
 */
var $vs = {
    loadAdminPanel: function() {
        // Checking if variable is defined
        if(typeof $baseURL == 'undefined' || typeof $path == 'undefined' || typeof $langCode == 'undefined') {
            console.log("$baseURL, $path or $langCode variable is not defined, please specify it to load Admin Panel");
            return false;
        }
        // Loading admin panel
        var $adminPanelURL = $baseURL+'publicbar?path='+$path+'&code='+$langCode;
        $.get($adminPanelURL)
        .done(function(data){
            if(data.status == true) $('body').append(data.html);
            else console.log(data.message);
        })
        .fail(function(jqXHR, textStatus){
            console.log(textStatus);
        });
    }
}
/**
 * Jquery global action
 */
$('.back a').click(function(e) { console.log('here');
    window.history.back();
    e.preventDefault();
});
