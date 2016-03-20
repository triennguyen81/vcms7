<style type="text/css">
ul.check-list {
    list-style: none;
    padding: 0px;
}
.category-container {
    overflow: scroll;
    height: 100px;
    border: 1px solid #ccc;
    padding: 5px 0px 0px 10px;
}
</style>
<div class="category-container">
    <ul class="check-list">
    {% for row in categories %}
    {% set listyle = '' %}
    {% if not row.isRoot %}
        {% if row.getLevel > 0 %}{% set listyle = ' style="padding-left: ' ~ (row.getLevel*19) ~ 'px;"' %}{% endif %}
        <li{{ listyle | raw }}><input{% if data.isInCategory(row.getId) %} checked{% endif %} name="{{ catprefix }}categories[]" value="{{ row.getId }}" type="checkbox" class="minimal" /> &nbsp; {{ row.getCategoryTitle(0,'') }}</li>
    {% endif %}
    {% endfor %}
    </ul>
</div>
<script type="text/javascript">
jQuery(function ($) {
    //iCheck for checkbox and radio inputs
    $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
        checkboxClass: 'icheckbox_minimal-blue',
        radioClass: 'iradio_minimal-blue'
    });
});
</script>
