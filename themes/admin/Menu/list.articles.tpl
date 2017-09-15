<ul class="check-list">
{% for row in articles %}
<li><input value="{{ row.getId }}" name="chkIdArt[]" type="checkbox" class="chkArticle minimal" /> {{ row.getTitle }}</li>
{% endfor %}
</ul>
{% if loadScript %}
<script type="text/javascript">
//iCheck for checkbox and radio inputs
$('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
    checkboxClass: 'icheckbox_minimal-blue',
    radioClass: 'iradio_minimal-blue'
});
$vsAdmin.initCheckAll('#frm-article-search', '#chkSearchAllArt', '.chkArticle');
</script>
{% endif %}
