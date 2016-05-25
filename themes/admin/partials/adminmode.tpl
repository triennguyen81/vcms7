{% if SESSION.get('admin_mode') == 'language' %}{% include 'partials/editable.tpl' %}{% endif %}
{% if ADMIN.mode == 'adminmenu' %}
<style type="text/css">
.method {
    padding: 10px;
}
</style>
<script type="text/javascript">
$('#menu-method').on('change',function() {
    var cUrl = '{{ REQUEST.vs() }}';
    var method = $(this).val();
    var url = '{{ BASE_URL }}{{ BASE_ADMIN }}?vs=adminmenu/changemethod&url='+cUrl+'&method='+method;
    $(location).attr('href', url);
});
</script>
    {% if SESSION.get('adminmenu_method') == 'drag' %}
        {% include 'Adminmenu/editsidebar_js.tpl' %}
    {% else %}
        {% include 'partials/editable.tpl' %}
    {% endif %}
{% endif %}
