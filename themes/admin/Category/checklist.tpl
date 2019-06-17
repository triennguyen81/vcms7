<style type="text/css">
ul.check-list {
    list-style: none;
    padding: 0px;
}
.category-container {
    overflow: scroll;
    /*height: 200px;*/
    border: 1px solid #ccc;
    padding: 5px 0px 0px 10px;
}
.category-expand,
.category-check {
    cursor: pointer;
}
</style>
<div class="category-container" style="height: {% if height is not empty %}{{ height }}{% else %}300{% endif %}px">
    <ul class="check-list"{% if categorySize > 100 %} id="check-list-container"{% endif %}>
    {% for row in categories %}
    {% set listyle = '' %}
        {% if row.getLevel > 0 %}{% set listyle = ' style="padding-left: ' ~ (row.getLevel*19) ~ 'px;"' %}{% endif %}
        <li{{ listyle | raw }} id="category-{{ row.getId }}">
            <input{{ data.childOf(row.getId) or row.getId in REQUEST.get('categories')? ' checked="checked"' }} {% if data.getId %}data-id="{{ row.getId }}" data-object="{{ data.getModuleName }}" data-object-id="{{ data.getId }}"{% else %}name="{{ categoryPrefix }}categories[]"{% endif %} value="{{ row.getId }}" type="checkbox" class="{{ data.getId?'category-autosave ':''}}minimal" /> &nbsp; {{ row.getCategoryTitle(0,'') }}
            {% if categorySize > 100 %}
            <i data-level="{{ row.getLevel }}" data-id="{{ row.getId }}" class="text-green category-expand fa fa-plus-circle"></i>
            <i style="display:none;" data-id="{{ row.getId }}" class="text-green category-check fa fa-check-circle"></i>
            {% endif %}
        </li>
    {% endfor %}
    </ul>
</div>
<script>
{% if ajax %}
jQuery(function ($) {
    //iCheck for checkbox and radio inputs
    $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
        checkboxClass: 'icheckbox_minimal-blue',
        radioClass: 'iradio_minimal-blue'
    });
});
{% endif %}
</script>
