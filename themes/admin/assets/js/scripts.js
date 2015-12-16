function checkAll() {
    var checkAll = $("input[name*='chkAll']");
    var checkboxes = $("input[name*='chkId']");
    checkAll.on('ifChecked ifUnchecked', function(event) {
        if (event.type == 'ifChecked') {
            checkboxes.iCheck('check');
        } else {
            checkboxes.iCheck('uncheck');
        }
    });
}
function submit_form(frm, action, str){
    var flag = 1;
    var upd = document.getElementById('selUpdate').value;
    if(upd == 'del' || upd == 'delAll'){
        if(confirm(str) == false){
            flag = 0;
        }
    }
    if(flag == 1){
        frm.action = action;
        frm.submit();
    }
}
function doUpdate(url){
    var chk = document.getElementsByName('chkId[]');
    for(i=0; i<chk.length; i++){
        if(chk[i].checked == true){
            submit_form(document.getElementById('frm'), url, msgDelete);
            return true;
        }
    }
}
function open_popup(url)
{
    var w = 880;
    var h = 570;
    var l = Math.floor((screen.width-w)/2);
    var t = Math.floor((screen.height-h)/2);
    var win = window.open(url, 'ResponsiveFilemanager', "scrollbars=1,width=" + w + ",height=" + h + ",top=" + t + ",left=" + l);
}
$(function(){
    /**
    * Author: Zizaco (http://forums.laravel.io/viewtopic.php?pid=32426)
    * Tweaked by rydurham
    *
    * Restfulize any hiperlink that contains a data-method attribute by
    * creating a mini form with the specified method and adding a trigger
    * within the link.
    * Requires jQuery!
    *
    * Ex:
    * <a href="post/1" data-method="delete">destroy</a>
    * // Will trigger the route Route::delete('post/(:id)')
    *
    *
    * Update:
    *  - This method will now ignore elements that have a '.disabled' class
    *  - Adding the '.action_confirm' class will trigger an optional confirm dialog.
    *  - Adding the Session::token to 'data-token' will add a hidden input for needed for CSRF.
    *
    */
    $('[data-method]').not(".disabled").append(function(){
        var methodForm = "\n"
        methodForm += "<form action='"+$(this).attr('href')+"' method='POST' style='display:none'>\n"
        methodForm += " <input type='hidden' name='_method' value='"+$(this).attr('data-method')+"'>\n"
        if ($(this).attr('data-token'))
        {
            methodForm +="<input type='hidden' name='_token' value='"+$(this).attr('data-token')+"'>\n"
        }
        methodForm += "</form>\n"
        return methodForm
    })
    .removeAttr('href')
    .attr('onclick',' if ($(this).hasClass(\'action_confirm\')) { if(confirm(msgDelete)) { $(this).find("form").submit(); } } else { $(this).find("form").submit(); }');

    $('.date-picker').datetimepicker({
        pickTime: false,
        autoclose:true,
        icons: {
            time: "fa fa-clock-o",
            date: "fa fa-calendar",
            up: "fa fa-arrow-up",
            down: "fa fa-arrow-down"
        }
    });

    $('.time-picker').datetimepicker({
        pickDate: false,
        autoclose: true,
        icons: {
            time: "fa fa-clock-o",
            date: "fa fa-calendar",
            up: "fa fa-arrow-up",
            down: "fa fa-arrow-down"
        }
    });

    $('.date-time-picker').datetimepicker({
        autoclose: true,
        icons: {
            time: "fa fa-clock-o",
            date: "fa fa-calendar",
            up: "fa fa-arrow-up",
            down: "fa fa-arrow-down"
        }
    });

    var elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch'));

    elems.forEach(function(html) {
        var switchery = new Switchery(html, {
                                    color          : '#3cc8ad'
                                  , secondaryColor : '#db5554'
                                  , className      : 'switchery'
                                  , disabled       : false
                                  , disabledOpacity: 0.5
                                  , speed          : '0.5s'
        });
    });

    $('.image-up').ezdz({
        text: msgEzdz,
        validators: {
            maxWidth:  MAX_IMG_SIZE,
            maxHeight: MAX_IMG_SIZE,
            maxSize: MAX_UPLOAD_IMG + '000000'
        },
        reject: function(file, errors) {
            if (errors.mimeType) {
                alert(file.name + ' phải là hình ảnh.');
            }
            if (errors.maxSize) {
                alert(file.name + ' phải có kích thước nhỏ hơn ' + MAX_UPLOAD_IMG + 'MB');
            }
            if (errors.maxWidth) {
                alert(file.name + ' phải có chiều rộng nhỏ hơn ' + MAX_IMG_SIZE + 'px');
            }
            if (errors.maxHeight) {
                alert(file.name + ' phải có chiều dài nhỏ hơn ' + MAX_IMG_SIZE + 'px');
            }
        }
    });
    $('.image-up').on("change", function(){
        if($(this).val() === ''){
            console.log('empty');
            $('.ezdz-dropzone img').remove();
        }
    });
    $.ionTabs("#nav-tabs-custom", {
        type: "storage"
    });
});