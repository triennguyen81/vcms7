var $adminPanelUrl = "{{ BASE_URL }}{{ BASE_ADMIN }}?vs=admin/publicbar&path={{ path }}&code={{ langCode }}";
$.get($adminPanelUrl)
.done(function(data){
    if(data.status == true) $('body').append(data.html);
    else console.log(data.message);
})
.fail(function(jqXHR, textStatus){
    console.log(textStatus);
});
