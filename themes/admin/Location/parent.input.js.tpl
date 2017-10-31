<script type="text/javascript">
$(document).ready(function() {
    $vsAdmin.selectSearch({
        container: $('#location-parent-id'),
        url: '{{ BASE_URL }}location/suggest',
        tokenSeparators: false
    });
});
</script>
