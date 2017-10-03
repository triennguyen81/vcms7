{% include 'Profile/form.modal.tpl' %}
{% include 'Profile/form.modal.js.tpl' %}
<script type="text/javascript">
// Select2 remote search config for deliver
var $deliverSearchData = {
    container: $('.warehouse-deliver'),
    url: '{{ BASE_URL }}profile/suggest',
    language: {
        errorLoading: function() {
            return '{% lang warehouse_profile_search_not_found_message = 'Không tìm thấy thông tin người giao hàng. Bạn muốn thêm thông tin mới? <a class="create-profile-link" href="#">bấm vào đây</a>.' %}';
        }
    }
}

$('body').on('click','.create-profile-link', function(){
    $('.warehouse-deliver').select2('close');
    $('.btn-add-profile').trigger('click');
});

// Apply select2 remote search
$(document).ready(function(){
    $vsAdmin.selectSearch($deliverSearchData);
});

// Auto add product name
var initProfileName = function() {
    var $searchValue = $('.select2-search__field').val();
    $('#frm-profile #first-name').val($searchValue).trigger('change');
}
</script>
