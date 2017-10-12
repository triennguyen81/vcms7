{% extends 'layout.tpl' %}

{% block custom_css %}
<style type="text/css">
    .group_link{
        display: block;
    }
</style>
{% endblock custom_css %}
{% block header %}{{ LANG.t(REQUEST.vs(1) ~ '_setting_header', "Cấu hình") }} {% endblock %}
{% block body %}

{% if firstGroup %}
    {% set group = firstGroup %}

    <div class="col-md-6">
        {% if group.list_settings %}
            {% include 'Setting/form_update.tpl' %}
        {% endif %}

        {% for group in firstGroup.list_groups_lv2 %}
            {% if loop.index is even %}
                {% include 'Setting/form_update.tpl' %}
            {% endif %}
        {% endfor %}
    </div>

    <div class="col-md-6">
        {% for group in firstGroup.list_groups_lv2 %}
            {% if loop.index is odd %}
                {% include 'Setting/form_update.tpl' %}
            {% endif %}
        {% endfor %}
    </div>
{% endif %}

{% endblock body %}
{% block custom_js %}
<script type="text/javascript">
var rteHeight = 200;
</script>
{% include 'partials/rte.tpl' %}
{% include 'File/Input/container.js.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}bootstrap-number-input/bootstrap-number-input.js"></script>
<script type="text/javascript">
$(document).ready(function(){
    $('.setting_number').bootstrapNumber();

    $('.quick_update_single').click(function(){
        blockPage();

        var key = $(this).val();
        var value = $('#' + key).val();

        var request = $.ajax({
            url: "{{ MODULE_URL }}UpdateSingle",
            method: "POST",
            data: { key : key, value : value }
        });

        request.done(function(data) {
            // data = JSON.parse(data);

            if (data['result']) {
                notie.alert(1, data['msg'], 3);
            } else {
                notie.alert(3, data['msg'], 3);
            }
        });

        request.fail(function( jqXHR, textStatus ) {
            notie.alert(3, "Request failed: " + textStatus, 3);
        });

        unBlockPage();
    });
});

function quickUpdateSingle(key, value) {
    blockPage();

    var request = $.ajax({
        url: "{{ MODULE_URL }}UpdateSingle",
        method: "POST",
        data: { key : key, value : value }
    });

    request.done(function(data) {
        // data = JSON.parse(data);

        if (data['result']) {
            notie.alert(1, data['msg'], 3);
        } else {
            notie.alert(3, data['msg'], 3);
        }
    });

    request.fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus, 3);
    });

    unBlockPage();
}
</script>
{% endblock custom_js %}