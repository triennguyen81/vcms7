<div class="input-group">
    <input value="{{ folder.getTitle }}" placeholder="{% lang file_folder_name_placehoder = 'Nhập vào tên thư mục' %}" id="folder-name" type="text" name="name" class="form-control" autofocus="autofocus"/>
    <span class="input-group-btn">
        <button id="btn-save-folder" class="btn btn-primary" type="submit">{% lang global_save = 'Lưu' %}</button>
    </span>
</div>
<p id="folder-name-message" class="text-red"></p>
<!-- <p><a id="folder-advance-link" href="#">Thêm tuỳ chọn</a></p> <div id="folder-advance" class="row" style="display: none;"> <div class="col-md-12">Test</div> </div> -->
<script type="text/javascript">
    // $('#folder-advance-link').on('click', function(){
    //     $('#folder-advance').show('slow');
    // });
    $('#folder-name').focus();

    $('#btn-save-folder').click(function (event) {
        var $folderName = $('#folder-name');
        var $name = $folderName.val();

        if ($name == '') {
            $('#folder-name-message').append('{% lang file_folder_name_required = ' Tên thư mục không được để trống ' %}');
            $('#folder-name-message').show('slow');
            return false;
        }

        $vsAdmin.post('{{ MODULE_URL }}folder/save', {
            data: {
                id: {{ folder.getId?folder.getId:0 }},
                parent_id: {{ folder.getId?folder.getParentId:parentFolder.getId }},
                name: $name
            },
            success: function ($response) {
                location.reload();
            },
            fail: function ($response) {
                $('#folder-name-message').append($response.message);
                $('#folder-name-message').show('slow');
            }
        });
    });

    $(document).keypress(function (event) {
        var $folderName = $('#folder-name');
        var $name = $folderName.val();
        if (event.which == 13) {
            if ($name == '') {
                $('#folder-name-message').append('{% lang file_folder_name_required = ' Tên thư mục không được để trống ' %}');
                $('#folder-name-message').show('slow');
                return false;
            }

            $vsAdmin.post('{{ MODULE_URL }}folder/save', {
                data: {
                    id: {{ folder.getId?folder.getId:0 }},
                    parent_id: {{ folder.getId?folder.getParentId:parentFolder.getId }},
                    name: $name
                },
                success: function ($response) {
                    location.reload();
                },
                fail: function ($response) {
                    $('#folder-name-message').append($response.message);
                    $('#folder-name-message').show('slow');
                }
            });
        }
    });
</script>