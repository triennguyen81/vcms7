{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('language_index_header',"Quản lý ngôn ngữ") }}{% endblock %}
{% block body %}
<div class="row">
    <div class="col-md-12">
        <div class="box box-info">
            <div class="box-header width-border">
                <i class="fa fa-book text-light-blue"></i>
                <h3 class="box-title">{{ LANG.t('language_search_result',"Kết quả tìm kiếm cho cụm từ") }}: <b>{{ keyword }}</b></h3>
            </div>
            <div class="box-body">
                {% for key,langitem in langitems %}
                    <div class="item-key bg-aqua">
                    <label>{{ key }}</label></div>
                    <div class="row item-group">
                        <div class="form-group">
                        {% for language in languages %}
                            <div class="col-sm-4">
                            <label>{{ language.getName }}</label>
                            <textarea class="form-control" {% if not langitem[language.getId] %}placeholder="{{ LANG.t('language_not_translated',"Chưa được dịch") }}"{% endif %}>{{ langitem[language.getId] }}</textarea>
                        </div>
                        {% endfor %}
                    </div>
                    </div>
                {% endfor %}
            </div>
            <div class="box-footer"></div>
        </div>
    </div>
</div>
{% endblock %}
{% block custom_css %}
<style>
.item-key { padding: 5px 0px 0px 10px; }
.item-group { margin-bottom: 20px; }
</style>
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
<script>
function viewgroup(group) {
    url = '{{ MODULE_URL }}viewgroup/';// + group + '/{{ language.getId }}/{{ langtype }}';
    $.get(url,{ group: group, languageid: '{{language.getId}}', langtype: '{{ langtype }}'})
    .done(function(data) {
        $("#group-items").html(data);
    });
}

function saveLangItem(btn) {
    blockPage();

    var key = btn.val();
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
    btn.attr('disabled','disabled');
}

$(document).ready(function(){
    $('#group-items').on('change','textarea', function() {
        key = $(this).attr('id');
        btnkey = key.replace("li-","btn-");
        $('#'+btnkey).removeAttr('disabled');
        saveLangItem($('#'+btnkey));
    });

    $('#group-items').on('click','.btn-save',function(){
        saveLangItem($(this));
    });

    $('#group-items').on('click','.btn-delete', function(){
        blockPage();

        var key = $(this).val();

        var request = $.ajax({
            url: "{{ MODULE_URL }}deleteitem",
            method: "POST",
            data: { key : key, langtype: '{{ langtype }}', langid: {{ langid }} }
        });

        request.done(function(msg) {
            if(msg == 'false') {
                alert('{{ LANG.t('language_delete_item_error',"Có lỗi xảy ra trong quá trình xoá đoạn văn bản") }}');
            }
            else {
                alert(msg);
                $('#tr-' + key).remove();
            }
        });

        request.fail(function( jqXHR, textStatus ) {
            alert( "Request failed: " + textStatus );
        });

        unBlockPage();
    });
});
</script>
{% endblock %}
