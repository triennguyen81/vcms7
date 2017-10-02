<script type="text/javascript">
{% if menuItem.getObjectType == 'Category' %}
$vsAdmin.selectSearch({
    container: $('.menu-select-category'),
    url: '{{ BASE_URL }}category/suggest',
});
{% elseif menuItem.getObjectType == 'Article' %}
$vsAdmin.selectSearch({
    container: $('.menu-select-article'),
    url: '{{ BASE_URL }}article/suggest'
});
{% endif %}
</script>
