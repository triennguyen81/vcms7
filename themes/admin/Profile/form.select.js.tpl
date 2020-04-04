<script>
$(document).ready(function(){
    $vsAdmin.selectSearch({
        container: $('.profile-select-user'),
        url: '{{ BASE_URL }}profile/suggest',
        displaySelectedMessage: true
    });
});
</script>