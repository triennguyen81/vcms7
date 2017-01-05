{% for row in categories %}
<li style="padding-left: {{ level*19 }}px" id="category-{{ row.getId }}">
    <input{{ data.childOf(row.getId) or row.isRoot ? ' checked="checked"' }} name="{{ catprefix }}categories[]" value="{{ row.getId }}" type="checkbox" class="minimal" /> &nbsp; {{ row.getCategoryTitle(0,'') }}
    {% if not row.isLeaf %}<i data-id="{{ row.getId }}" class="text-green category-expand fa fa-plus-circle"></i>{% endif %}
</li>
{% endfor %}
<script type="text/javascript">
jQuery(function ($) {
    //iCheck for checkbox and radio inputs
    $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
        checkboxClass: 'icheckbox_minimal-blue',
        radioClass: 'iradio_minimal-blue'
    });
});
</script>
