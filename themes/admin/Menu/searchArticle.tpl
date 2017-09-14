<ul class="check-list">
{% for row in articleSearchResults %}
<li><input value="{{ row.getId }}" name="chksIdArt[]" type="checkbox" class="chksArticle minimal" /> {{ row.getTitle }}</li>
{% endfor %}
</ul>
<script type="text/javascript">
    //iCheck for checkbox and radio inputs
$('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
    checkboxClass: 'icheckbox_minimal-blue',
    radioClass: 'iradio_minimal-blue'
});
$vsAdmin.initCheckAll('#frm-sarticles', '#chksAllArt', '.chksArticle');
</script>
