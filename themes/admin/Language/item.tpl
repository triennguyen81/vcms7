<div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{{ LANG.t('language_group_item',"Chỉnh sửa cho nhóm từ") }}: <b>{{ langgroup }}</b></h3>
        </div>
        <div class="box-body no-padding">
            <table class="table">
                <tr>
                <th style="width: 120px">{{ LANG.t('language_item_key',"Khoá") }}</th>
                <th>{{ LANG.t('language_item_value',"Đoạn văn bản") }}</th>
                <th style="width: 40px">{{ LANG.t('language_item_save',"Lưu") }}</th>
                <th style="width: 40px">{{ LANG.t('language_item_delete',"Xoá") }}</th>
            </tr>
            {% for langitem in langitems %}<tr>
                <td>{{ langitem.getKey }}</td>
                <td><textarea id="li-{{ langitem.getKey }}" class="form-control">{{ langitem.getValue }}</textarea></td>
                <td><button class="btn btn-success btn-save" type="button" value="{{ langitem.getKey }}" title="{{ LANG.t('language_item_btn_save', "Lưu chỉnh sửa cho khoá này") }}"><i class="fa fa-save"></i></button></td>
                <td><button class="btn btn-danger" type="button" value="{{ langitem.getId }}" title="{{ LANG.t('language_item_btn_delete', "Xoá khoá này") }}"><i class="fa fa-remove"></i></button></td>
                </tr>
            {% endfor %}
        </table>
        </div>
        <div class="box-footer"></div>
</div>
<script>
$(document).ready(function(){
    $('.btn-save').click(function(){
        blockPage();

        var key = $(this).val();
        var value = $('#li-' + key).val();
        var langid = {{ langid }};
        var langtype = '{{ langtype }}';

        var request = $.ajax({
            url: "{{ MODULE_URL }}saveitem",
            method: "POST",
            data: { langid: langid, langtype: langtype, key : key, value : value }
        });

        request.done(function(msg) {
            alert(msg);
        });

        request.fail(function( jqXHR, textStatus ) {
            alert( "Request failed: " + textStatus );
        });

        unBlockPage();
    });

    $('.btn-danger').click(function(){
        blockPage();

        var key = $(this).val();

        var request = $.ajax({
            url: "{{ MODULE_URL }}DeleteSingle",
            method: "POST",
            data: { key : key}
        });

        request.done(function(msg) {
            alert(msg);
            $('#frm_' + key).remove();
        });

        request.fail(function( jqXHR, textStatus ) {
            alert( "Request failed: " + textStatus );
        });

        unBlockPage();
    });
});
</script>
