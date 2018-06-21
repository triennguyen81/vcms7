<script type="text/javascript">
$('body').on('ifChecked ifUnchecked','.area-autosave',function(e){
    var $areaId = $(this).data('id');
    var $objectId = {{ shipping.getId?shipping.getId:0 }};
    // Identify action (url)
    var $url = '{{ MODULE_URL }}';
    if(e.type=='ifChecked') $url += 'addToArea';
    else $url += 'removeFromArea';

    $vsAdmin.post($url, {
        data: { area_id: $areaId, shipping_id: $objectId },
        fail: function($response) {
            notie.alert(3, $response.message, 3);
        }
    });
});

$('body').on('click','.area-check', function() {
    var $id = $(this).data('id');
    $('.parent-'+$id).iCheck('check');
});
/**
 * Action call when click on expand button.
 */
$('body').on('click','.area-expand', function(){
    var $id = $(this).data('id');
    var $level = $(this).data('level');

{% if shipping.getId %}
    {% set areaString = "" %}
    {% for area in shipping.parents %}
        {% set areaString = areaString~"&areaIds[]="~area.getId %}
    {% endfor %}
{% endif %}

    var $url = "{{ BASE_URL }}location/loadAreaChildren{{ areaString|raw }}";
    var $button = $(this);

    $vsAdmin.post($url, {
        data: {id: $id, level: $level, areaPrefix: '{{ areaPrefix }}'{% if shipping.getId %}, itemId: {{ shipping.getId }}{% endif %} },
        success: function($response) {
            $('#area-'+$id).after($response.html);
            var $check = $button.next();
            $check.toggle('on');
            $button.remove();
        },
        fail: function($response) {
            notie.alert(3, $response.message, 3);
        }
    });
});
</script>
