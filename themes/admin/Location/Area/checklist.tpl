<style type="text/css">
ul.check-list {
    list-style: none;
    padding: 0px;
}
.area-container {
    overflow: scroll;
    /*height: 200px;*/
    border: 1px solid #ccc;
    padding: 5px 0px 0px 10px;
}
.area-expand,
.area-check {
    cursor: pointer;
}
</style>
<div class="area-container" style="height: {% if height is not empty %}{{ height }}{% else %}300{% endif %}px">
    <ul class="check-list"{% if areaSize > 100 %} id="check-list-container"{% endif %}>
    {% for row in areas %}
    {% set listyle = '' %}
        {% if row.getLevel > 0 %}{% set listyle = ' style="padding-left: ' ~ (row.getLevel*19) ~ 'px;"' %}{% endif %}
        <li{{ listyle | raw }} id="area-{{ row.getId }}">
            <input{{ data.childOf(row.getId) ? ' checked="checked"' }} {% if data.getId %}data-id="{{ row.getId }}" data-object="{{ data.getModuleName }}" data-object-id="{{ data.getId }}"{% else %}name="{{ areaPrefix }}areas[]"{% endif %} value="{{ row.getId }}" type="checkbox" class="{{ data.getId?'area-autosave ':''}}minimal" /> &nbsp; {{ row.getTitle }}
            <i data-level="{{ row.getLevel }}" data-id="{{ row.getId }}" class="text-green area-expand fa fa-plus-circle"></i>
            <i title="Chọn tất cả khu vực con" style="display:none;" data-id="{{ row.getId }}" class="text-green area-check fa fa-check-circle"></i>
        </li>
    {% endfor %}
    </ul>
</div>
<script type="text/javascript">
{% if ajax %}
//iCheck for checkbox and radio inputs
$('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
    checkboxClass: 'icheckbox_minimal-blue',
    radioClass: 'iradio_minimal-blue'
});
{% endif %}
</script>
