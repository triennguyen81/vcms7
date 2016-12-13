<script type="text/javascript">
$('.btn-edit').click(function() {
    editItem($(this));
});
function openEdit(url){
	window.open(
		url,
		'_self' // <- This is what makes it open in a new window.
	);
}
</script>
