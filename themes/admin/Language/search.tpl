{% extends 'layout.tpl' %}
{% block header %}{% lang language_index_header = "Quản lý ngôn ngữ" %}{% endblock %}
{% block body %}
<div class="col-md-12">
    {% include 'Language/quicksearch.tpl' %}
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-book text-light-blue"></i>
            <h3 class="box-title">{% lang language_search_result = "Kết quả tìm kiếm cho cụm từ" %}: <b>{{ keyword }}</b></h3>
            {% include 'partials/paging.tpl' %}
        </div>
        <div class="box-body" id="group-items">
            {% for key,langitem in langitems %}
                <div class="item-key bg-aqua">
                <label>{{ key }}</label></div>
                <div class="row item-group">
                    <div class="form-group">
                    {% for language in languages %}
                        <div class="col-sm-4">
                        <label>{{ language.getName }}</label>
                        <div class="box-tools pull-right">
                            <button id="btn-{{ key }}-{{ language.getId }}" value="{{ key }}" class="btn btn-success btn-save" disabled><i class="fa fa-save"></i></button>
                        </div>
                        <textarea id="li-{{ key }}-{{ language.getId }}" class="form-control" {% if not langitem[language.getId] %}placeholder="{% lang noedit language_not_translated = "Chưa được dịch" %}"{% endif %}>{{ langitem[language.getId] }}</textarea>
                        <input type="hidden" id="hi-{{key}}-{{ language.getId }}" value="{{ language.getId }}" />
                    </div>
                    {% endfor %}
                </div>
                </div>
            {% endfor %}
        </div>
        <div class="box-footer">
            {% include 'partials/paging.tpl' %}
        </div>
    </div>
</div>
{% endblock %}
{% block custom_css %}
<style>
.item-key { padding: 5px 0px 0px 10px; }
.item-group { margin-bottom: 20px; }
.btn-save { padding: 3px 8px; }
</style>
{% endblock %}
{% block custom_js %}
<script>
function saveLangItem(btn) {
    blockPage();

    var key = btn.val();
    var btnid = btn.attr('id');

    var taid = btnid.replace('btn-','li-');
    var value = $('#' + taid).val();

    var inid = btnid.replace('btn-','hi-')
    var langid = $('#' + inid).val();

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

});
</script>
{% endblock %}
