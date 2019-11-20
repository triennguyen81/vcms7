<div id="file-upload-container" style="display: none">
    {% if SETTING.s('file_allow_multiple_storage') %}
    <div class="row">
        <div class="col-md-12">
            <div class="form-group storage-type">
                <label class="control-label text-left" style="margin-right: 1rem">{% lang file_storage_type = 'Nơi lưu trữ' %}: </label>
                <div class="s-radio"><input type="radio" name="storage_type" value="{{ constant('VSFileStorageType::LOCAL') }}" checked class="minimal" /> {% lang file_storage_local = 'Tại máy chủ' %}</div>
                <div class="s-radio"><input type="radio" name="storage_type" value="{{ constant('VSFileStorageType::GOOGLE_CLOUD_BUCKET') }}" class="minimal" /> {% lang file_storage_google_cloud_bucket = 'Google Cloud Bucket' %}</div>
            </div>
        </div>
    </div>
    {% endif %}
    <table class="table table-hover table-striped" style="max-width: 600px">
        <thead>
            <tr>
                <th style="width: 40px">{% lang global_number = 'STT'%} </th>
                <th>{% lang file_name = 'Tên file' %}</th>
                <th style="width: 100px">{% lang file_type = 'Kiểu file' %}</th>
                <th style="width: 100px">{% lang file_size = 'Dung lượng' %}</th>
                <th style="width: 50px">{% lang global_delete = 'Xoá' %}</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>
    <button id="btn-file-start-upload" class="btn btn-primary">{% lang file_btn_start_upload = 'Bắt đầu tải file' %}</button>
</div>
