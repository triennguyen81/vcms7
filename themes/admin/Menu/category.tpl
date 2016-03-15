<ul class="check-list">
{% for row in categories %}
{% set listyle = '' %}
{% if not row.isRoot %}
    {% if row.getLevel(1) > 0 %}{% set listyle = ' style="padding-left: ' ~ (row.getLevel(1)*19) ~ 'px;"' %}{% endif %}
    <li{{ listyle | raw }}><input name="chkIdCat[]" value="{{ row.getId }}" type="checkbox" class="minimal" /> &nbsp; {{ row.getCategoryTitle(0,'') }}</li>
{% endif %}
{% endfor %}
</ul>
<input name="chkAllCat" type="checkbox" class="minimal" /> &nbsp; <b>{{ LANG.t('menu_check_all',"Chọn tất cả") }}</b>
{% if ajax %}
<script type="text/javascript">
checkAll('chkAllCat','chkIdCat');
jQuery(function ($) {
    //iCheck for checkbox and radio inputs
    $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
        checkboxClass: 'icheckbox_minimal-blue',
        radioClass: 'iradio_minimal-blue'
    });
});
</script>
{% endif %}
