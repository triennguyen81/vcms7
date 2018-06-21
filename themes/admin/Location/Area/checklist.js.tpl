<script type="text/javascript">
$('body').on('ifChecked ifUnchecked','.area-autosave',function(e){
    var $areaId = $(this).data('id');
    var $object = $(this).data('object');
    var $objectId = $(this).data('object-id');
    // Identify action (url)
    var $url = '{{ BASE_URL }}location/';
    if(e.type=='ifChecked') $url += 'addobject';
    else $url += 'removeobject';

    $vsAdmin.post($url, {
        data: { object: $object, area_id: $areaId, id: $objectId },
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
