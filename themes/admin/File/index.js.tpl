{#<script type="text/javascript" src="{{ VENDOR_THEME_URL }}lazyload/lazyload.js"></script>#}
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
                page: $page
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

    $("#sticker").sticky({topSpacing: 50, zIndex: 999});
    $vsAdmin.initCheckAll('#form-multi-update-file', '#chk-all-file', '.chk-file');
    // Apply select2 remote search
    $vsAdmin.selectSearch({
        container: $('#select-destination'),
        url: '{{ MODULE_URL }}folder/suggest{{ returnURL }}',
    });

    // lazyload();
    $('#btn-multi-move').click(function(){
        $('#toolbar-extend').toggle('slow');
    });

    $('#select-destination').change(function(){
        $('#folder-destination').val($(this).val());
    });

    $('.btn-file-multi-update').click(function() {
        if($(this).data('type') == 'delete') {
            // Deleting type
            var $isError = false;
            var $html = '';
            $('.folder:checked').each(function(){
                if($(this).data('not-empty') == '') {
                    $html += '- '+$(this).data('title')+'<br />';
                    $isError = true;
                }
            });

            if($isError) {
                // Reset error message
                $('#ajax-error-msg').html('')
                .append('{% lang file_folder_multi_delete_not_empty = 'Hệ thống <b>không cho phép xoá thư mục không rỗng</b>. Trong danh sách mà bạn chọn có chứa các thư mục sau không rỗng' %}:<br />')
                .append($html);
                $('#ajax-error').show('slow');

                $('#ajax-info-title').text('{% lang global_instruction = 'Hướng dẫn' %}');
                $('#ajax-info-msg').html('{% lang file_folder_multi_delete_not_empty_help = 'Bạn muốn <b>bỏ chọn những thư mục không rỗng</b>? <a href="#" id="file-folder-unselect-inempty">Bấm vào đây</a>.' %}');
                $('#ajax-info').show('slow');

                return false;
            }
        }

        $('#form-multi-update-file').attr('action', $(this).data('url')).submit();
    });

    $(function(){
        var appendthis =  ("<div class='modal-overlay js-modal-close'></div>");

        $('a[data-modal-id]').click(function(e) {
            e.preventDefault();
        $("body").append(appendthis);
        $(".modal-overlay").fadeTo(500, 0.7);
        //$(".js-modalbox").fadeIn(500);
            var modalBox = $(this).attr('data-modal-id');
            $('#'+modalBox).fadeIn($(this).data());
        });


        $(".js-modal-close, .modal-overlay").click(function() {
            $(".modal-box, .modal-overlay").fadeOut(500, function() {
                $(".modal-overlay").remove();
            });

        });
    });
});

$('body').on('click','#file-folder-unselect-inempty',function($event) {
    $event.preventDefault();
    $('.folder:checked').each(function(){
        if($(this).data('not-empty') == '') {
            $(this).iCheck('uncheck');
        }
    });

    $('#ajax-error').hide('slow');
    $('#ajax-info').hide('slow');
});

$(window).resize(function() {
    $(".modal-box").css({
        top: -100,
    });
});
</script>
