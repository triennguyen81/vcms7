{% for row in areas %}
<li style="padding-left: {{ level*19 }}px" id="area-{{ row.getId }}">
    <input{% if row.getId in areaIds %} checked="checked"{% endif %} {% if itemId %}data-id="{{ row.getId }}"{% else %}name="{{ areaPrefix }}areas[]"{% endif %} value="{{ row.getId }}" type="checkbox" class="{{ itemId?'area-autosave ':''}}minimal parent-{{ parentId }}" /> &nbsp; {{ row.getTitle }}
    {% if not row.isLeaf %}<i data-level="{{ level }}" data-id="{{ row.getId }}" class="text-green area-expand fa fa-plus-circle"></i>{% endif %}
</li>
{% endfor %}
<script type="text/javascript">
//iCheck for checkbox and radio inputs
$('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
    checkboxClass: 'icheckbox_minimal-blue',
    radioClass: 'iradio_minimal-blue'
});
</script>
