<ul class="check-list">
{% for row in categories %}
{% set listyle = '' %}
{% if not row.isRoot %}
    {% if row.getLevel > 0 %}{% set listyle = ' style="padding-left: ' ~ (row.getLevel*19) ~ 'px;"' %}{% endif %}
    <li{{ listyle | raw }}><input name="chkIdCat[]" value="{{ row.getId }}" type="checkbox" class="minimal" /> &nbsp; {{ row.getCategoryTitle(0,'') }}</li>
{% endif %}
{% endfor %}
</ul>
{% if ajax %}
<script type="text/javascript">
jQuery(function ($) {
    //iCheck for checkbox and radio inputs
    $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
        checkboxClass: 'icheckbox_minimal-blue',
        radioClass: 'iradio_minimal-blue'
    });
});
checkAll('chkAllCat','chkIdCat');
</script>
{% endif %}
