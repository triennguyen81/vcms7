<script type="text/javascript">
$('.btn-edit').click(function() {
    editItem($(this));
});
$('.btn-edit-open').click(function() {
    var url = "{{ MODULE_URL }}edit/"+$(this).data('id');
	window.open(
		url,
		'_self' // <- This is what makes it open in a new window.
	);
});
</script>
