{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('language_index_header',"Quản lý ngôn ngữ") }}: <b>{{ language.getName }}</b> ({{ language.getNative }}){% endblock %}
{% block body %}
<div class="row">
    <div class="col-md-3">
        <div class="box box-info">
            <div class="box-header width-border">
                <i class="fa fa-bars text-light-blue"></i>
                <h3 class="box-title">{{ LANG.t('language_group_list',"Danh Sách Nhóm Từ") }}</h3>
            </div>
            <div class="box-body">
                <p>{{ LANG.t('language_choose_group',"Chọn nhóm từ để chỉnh sửa hoặc dịch") }}</p>
                <ul>
                {% for group in groups %}
                <li><a href="javascript:viewgroup('{{ group }}')">{{ group }}</a></li>
                {% endfor %}
                </ul>
            </div>
            <div class="box-footer"></div>
        </div>
    </div>
    <div id="group-items" class="col-md-9">
{% include 'Language/item.tpl' %}
    </div>
</div>
{% endblock %}
{% block custom_js %}
<script>
function viewgroup(group) {
    url = '{{ MODULE_URL }}viewgroup/';// + group + '/{{ language.getId }}/{{ langtype }}';
    $.get(url,{ group: group, languageid: '{{language.getId}}', langtype: '{{ langtype }}'})
    .done(function(data) {
        $("#group-items").html(data);
    });
}
</script>
{% endblock %}
