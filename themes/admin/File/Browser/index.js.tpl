<script type="text/javascript" src="{{ GLOBAL_ASSETS_URL }}js/vs.jquery.js"></script>
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
{% include 'File/form.upload.js.tpl' %}
<script type="text/javascript">
blockPage();

var $page = 1;
$(window).scroll(function() {
   if($(window).scrollTop() + $(window).height() == $(document).height()) {
        blockPage('<h1>{% lang file_loading_more = "Đang tải thêm file..." %}</h1>');

        $vsAdmin.post('{{ MODULE_URL }}loadpage',{
            data: {
                folder_id: {{ currentFolder.getId }},
                page: $page,
                select_type: '{{ browserSetting.limit(1)>1?'checkbox':'radio' }}'
            },
            success: function($response) {
                $('#file-browser-body').append($response.html);
                $vsAdmin.initCheck();
                $vsAdmin.initCheckAll('#form-multi-update-file', '#chk-all-file', '.chk-file');
                unBlockPage();
            },
            fail: function($response) {
                notie.alert(3, $response.message, 3);
                unBlockPage();
            }
      });

      $page++;
   }
});

$(document).ready(function() {
    unBlockPage();

    $("#sticker").sticky({topSpacing: 0, zIndex: 999});

    $vsAdmin.initCheckAll('#form-multi-update-file', '#chk-all-file', '.chk-file');
    // Apply select2 remote search
    $vsAdmin.selectSearch({
        container: $('#select-destination'),
        url: '{{ MODULE_URL }}folder/suggest{{ returnURL }}',
    });

    $('#btn-multi-move').click(function(){
        $('#toolbar-extend').toggle('slow');
    });

    $('#select-destination').change(function(){
        $('#folder-destination').val($(this).val());
    });

    /**
     * Process click select button.
     */
    $('#file-btn-select').click(function(){
        var $return = '{{ return }}';
        var $callback = '{{ callback }}';
        var $object = '{{ browserSetting.object|lower }}';
        var $group = '{{ browserSetting.group }}';
        var $target = '{{ REQUEST.get('target') }}';
        var $targetImage = '{{ REQUEST.get('target_image') }}';

        if($return == 'url') { // If return type is url
            var $data = $('.chk-file:checked').data('url');
            if(!$vsSystem.isEmpty($callback)) $vsSystem.call($callback, $data, parent.window);
            if(!$vsSystem.isEmpty($target)) parent.$('#'+$target).val($data);
            if(!$vsSystem.isEmpty($targetImage)) parent.$('#'+$targetImage).attr('src', $data);
        } else { // For other return type
            var $selectedQuantity = $('.chk-file:checked').length;
            if($selectedQuantity > ($limit-$quantity)) {
                $vsAdmin.showError('{% lang file_selected_over_limit = 'Bạn đã chọn file quá số lượng cho phép.' %}');
                $infoMessage = '- {% lang file_input_limit = 'Số lượng file cho phép' %} ' + $limit + '<br />'
                    + '- {% lang file_input_selected_quantity = 'Số lượng đã chọn' %}:' + ($selectedQuantity+$quantity) + '<br />'
                    + '- {% lang file_input_ignore_quantity = 'Số lượng cần loại bỏ' %}:' + ($selectedQuantity+$quantity-$limit) + '<br />'
                    + "{% lang file_input_auto_ingore = 'Vui lòng bỏ chọn bớt số file cần lựa chọn. Bạn muốn hệ thống tự động bỏ chọn file?<br />- <a href="#" class="file-unselect-top">Bấm vào đây để bỏ chọn từ trên xuống</a>.<br />- <a href="#" class="file-unselect-bottom">Bấm vào đây để bỏ chọn từ dưới lên</a>.' %}";
                $vsAdmin.showInfo($infoMessage);
                $('html, body').animate({
                   scrollTop: parseInt($("#file-folder-list").offset().top)
                }, 0);
                return false;
            }

            /*$vsAdmin.post('{{ MODULE_URL }}browser&object={{ browserSetting.object }}&group={{ browserSetting.group }}&alternate={{ browserSetting.alternate }}',
                {
                    data: $('.chk-file:checked').serialize(),
                    success: function($response) {
                        console.log('test');
                        window.parent.$('#file-list-'+$object+'-'+$group).append($response.html);
                    },
                    fail: function($response) {
                        $vsAdmin.showError($response.message);
                    }
                }
            );*/

            $.ajax('{{ MODULE_URL }}browser&object={{ browserSetting.object }}&group={{ browserSetting.group }}&alternate={{ browserSetting.alternate }}', {
                method: 'post',
                data: $('.chk-file:checked').serialize(),
            })
            .done(function($response) {
                if($response.status == false) {
                    $vsAdmin.showError($response.message);
                }
                else {
                    window.parent.$('#file-list-' + $object + '-' + $group).append($response.html);
                }
            })
            .fail(function($response) {
                $vsAdmin.showError($response.message);
            });
        }

        // Close the box
        parent.$('.vbox-close').trigger('click');
    });
});

var $quantity = {{ REQUEST.get('quantity')?REQUEST.get('quantity'):0 }};
var $limit = {{ browserSetting.limit(1) }};
/**
 * Unselect selected files from top.
 * @param  {Object} $event - Event object.
 */
$('body').on('click', '.file-unselect-top', function($event) {
    var $unselectQuantity = $('.chk-file:checked').length+$quantity-$limit;
    var $count = 1;
    $('.chk-file:checked').each(function(){
        if($count > $unselectQuantity) return false;

        $(this).iCheck('uncheck');
        $count++;
    });

    $vsAdmin.hideMessage();
    $event.preventDefault();
});
/**
 * Unselect selected files from bottom.
 * @param  {Object} $event - Event object.
 */
$('body').on('click', '.file-unselect-bottom', function($event) {
    var $unselectQuantity = $('.chk-file:checked').length+$quantity-$limit;
    var $count = 1;
    $('.chk-file:checked').reverse().each(function(){
        if($count > $unselectQuantity) return false;

        $(this).iCheck('uncheck');
        $count++;
    });

    $vsAdmin.hideMessage();
    $event.preventDefault();
});
</script>
