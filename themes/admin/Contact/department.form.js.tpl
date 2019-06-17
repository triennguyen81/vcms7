<script src="{{ GLOBAL_ASSETS_URL }}js/vs.map.js"></script>
<script src="https://maps.googleapis.com/maps/api/js?key={{ SETTING.s('google_map_api_key', 'AIzaSyBJUaQ1TMD51WpfWrl3-lM3O3hfYIQyigM') }}&libraries=places" type="text/javascript"></script>
<script>
$('.field-string-autoupdate').change(function() {
    $vsAdmin.post('{{ MODULE_URL }}updatestringfield', {
        data: {
            id: $(this).data('id'),
            value: $(this).val()
        },
        success: function($response) {},
        fail: function($response) {}
    });
});
$('.field-location-autoupdate').change(function(){
    $vsAdmin.post('{{ MODULE_URL }}updatelocationfield', {
        data: {
            id: $(this).data('id'),
            type: $(this).data('type'),
            value: $(this).val()
        },
        success: function($response) {
            if($response.type == 'address') {
                $('#msg-address-change').show();
            } else {
                $('#msg-address-change').hide();
            }
        }
    });
});

$('#btn-latlng').click(function() {
    $vsMap.getLatLngByAddress($('#field-location-0').val(), function($location) {
        var $count = 0;
        $('.check-latlng').each(function(){
            if($count == 0) $(this).val($location.lat());
            else $(this).val($location.lng());

            $(this).trigger('change');
            $count++;
        });
    });
});

{% if SETTING.s('contact_information_require_latlng', 0) %}
$("#frm-admin").validate({
    rules: {
        latitude: {
            required: true
        },
        longitude: {
            required: true
        }
    },
    messages: {
        latitude: {
            required: "{% lang noedit contact_information_require_latitude = 'Bạn chưa nhập tọa độ Latitude' %}",
        },
        longitude: {
            required: "{% lang noedit contact_information_require_longitude = 'Bạn chưa nhập tọa độ Longitude' %}",
        }
    }
});
{% endif %}
</script>
