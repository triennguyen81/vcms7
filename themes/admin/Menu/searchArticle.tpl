<ul class="check-list">
{% for row in articleSearchResults %}
<li><input value="{{ row.getId }}" name="chksIdArt[]" type="checkbox" class="minimal" /> {{ row.getTitle }}</li>
{% endfor %}
</ul>
<script type="text/javascript">
jQuery(function ($) {
    //iCheck for checkbox and radio inputs
    $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
        checkboxClass: 'icheckbox_minimal-blue',
        radioClass: 'iradio_minimal-blue'
    });
});
initCheckAll('chksAllArt','chksIdArt');
</script>
