{% for row in categories %}
<li style="padding-left: {{ level*19 }}px" id="category-{{ row.getId }}">
    <input{% if row.getId in categoryIds %} checked="checked"{% endif %} {% if itemId %}data-id="{{ row.getId }}" data-object="{{ objectType }}" data-object-id="{{ itemId }}"{% else %}name="{{ categoryPrefix }}categories[]"{% endif %} value="{{ row.getId }}" type="checkbox" class="{{ itemId?'category-autosave ':''}}minimal parent-{{ parentId }}" /> &nbsp; {{ row.getCategoryTitle(0,'') }}
    {% if not row.isLeaf %}<i data-level="{{ level }}" data-id="{{ row.getId }}" class="text-green category-expand fa fa-plus-circle"></i>{% endif %}
</li>
{% endfor %}
<script>
jQuery(function ($) {
    //iCheck for checkbox and radio inputs
    $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
        checkboxClass: 'icheckbox_minimal-blue',
        radioClass: 'iradio_minimal-blue'
    });
});
</script>
