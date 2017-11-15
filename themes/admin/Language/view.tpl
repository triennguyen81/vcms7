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
            <p class="form-inline">{% lang language_choose = "Chọn ngôn ngữ" %}:
                <select id="choose-language" class="form-control input-sm">
                    {% for item in languages %}
                    <option value="{{ item.getId }}"{% if item.getId == language.getId %} seleted{% endif %}>{{ item.getName }}</option>
                    {% endfor %}
                </select>
            </p>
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
{% set languageid = language.getId %}
{% include 'Language/saveitem.js.tpl' %}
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

$('#choose-language').change(function(){
    var url = '{{ MODULE_URL }}view{{ langtype }}/' + $(this).val();
    $(location).attr('href',url);
});

$('#group-items').on('click','.btn-delete', function(){
    var $itemId = $(this).data('id');

    $vsAdmin.post('{{ MODULE_URL }}deleteitem', {
        data: { item_id: $itemId },
        success: function($response) {
            notie.alert(1, $response.message, 3);
            $('#tr-' + $itemId).remove();
        },
        fail: function($response) {
            notie.alert(3, $response.message, 3);
        }
    });
});
</script>
{% endblock %}
