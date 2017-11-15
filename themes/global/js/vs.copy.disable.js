/* Function Disable Copy content in website
*  @author: Le Van Phu (phu.lv@vietsol.net)
*/
$.ctrl = function(key, callback, args) {
    $(document).keydown(function(e) {
        if(!args) args=[]; // IE barks when args is null
        if(e.keyCode == key.charCodeAt(0) && e.ctrlKey) {
            callback.apply(this, args);
            return false;
        }
    });
};

/* Disable Control Click in Windows */
$.ctrl('S', function() {
    return false;
});
$.ctrl('A', function() {
    return false;
});
$.ctrl('C', function() {
    return false;
});
$.ctrl('X', function() {
    return false;
});
/* Disable Command in Mac*/
$(document).on("keydown", function(e){
    if (e.keyCode == 67 && (e.ctrlKey || e.metaKey)){
       //it was Ctrl + C (Cmd + C)
       return false;
    }
});
