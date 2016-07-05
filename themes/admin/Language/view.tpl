{% extends 'layout.tpl' %}
{% block header %}{% lang language_index_header = "Quản lý ngôn ngữ" %}: <b>{{ language.getName }}</b> ({{ language.getNative }}){% endblock %}
{% block body %}
<div class="col-md-3">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang language_group_list = "Danh Sách Nhóm Từ" %}</h3>
        </div>
        <div class="box-body">
            <p>{% lang language_choose_group = "Chọn nhóm từ để chỉnh sửa hoặc dịch" %}</p>
            <ul class="list-group">
            {% for group in groups %}
                <li class="list-group-item">
                        <a href="javascript:viewgroup('{{ group }}')">{{ group }}</a>
                    </li>
            {% endfor %}
            </ul>
        </div>
        <div class="box-footer"></div>
    </div>
</div>
<div id="group-items" class="col-md-9">
{% include 'Language/quicksearch.tpl' %}
{% include 'Language/item.tpl' %}
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
<script type="text/javascript">
function viewgroup(group) {
    url = '{{ MODULE_URL }}viewgroup/';// + group + '/{{ language.getId }}/{{ langtype }}';
    $.get(url,{ group: group, languageid: '{{language.getId}}', langtype: '{{ langtype }}'})
    .done(function(data) {
        $("#group-items").html(data);
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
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

    request.done(function(data) {
        data = JSON.parse(data);

        if (data['error_msg'] == '') {
            if (data['success_msg'] != '') {
                notie.alert(1, data['success_msg'], 3);
            }
        } else {
            notie.alert(3, data['error_msg'], 3);
        }
    });

    request.fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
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

        request.done(function(data) {
            data = JSON.parse(data);

            if (data['error_msg'] == '') {
                if (data['success_msg'] != '') {
                    notie.alert(1, data['success_msg'], 3);
                    $('#tr-' + key).remove();
                }
            } else {
                notie.alert(3, data['error_msg'], 3);
            }
        });

        request.fail(function( jqXHR, textStatus ) {
            notie.alert(3, "Request failed: " + textStatus,3 );
        });

        unBlockPage();
    });
});
</script>
{% endblock %}
