<script>
$('body').on('ifChecked ifUnchecked','.category-autosave',function(e){
    var $categoryId = $(this).data('id');
    var $object = $(this).data('object');
    var $objectId = $(this).data('object-id');
    // Identify action (url)
    var $url = '{{ BASE_URL }}category/';
    if(e.type=='ifChecked') $url += 'addobject';
    else $url += 'removeobject';

    $vsAdmin.post($url, {
        data: { object: $object, category_id: $categoryId, id: $objectId },
        fail: function($response) {
            notie.alert(3, $response.message, 3);
        }
    });
});

$('body').on('click','.category-check', function() {
    var $id = $(this).data('id');
    $('.parent-'+$id).iCheck('check');
});
$('body').on('click','.category-expand', function(){
    var $id = $(this).data('id');
    var $level = $(this).data('level');
{% if data.getId %}
    {% set categoryString = "" %}
    {% for category in data.parents %}
    {% set categoryString = categoryString~"&categoryIds[]="~category.getId %}
    {% endfor %}
{% endif %}
    var $url = "{{ BASE_URL }}category/children{{ categoryString|raw }}";
    var $button = $(this);
    $.get($url, {id: $id, level: $level, categoryPrefix: '{{ categoryPrefix }}'{% if data.getId %}, objectType: '{{ data.getModuleName }}', itemId: {{ data.getId }}{% endif %} })
    .done(function(data){
        if(data.status == true) {
            $('#category-'+$id).after(data.html);
            var $check = $button.next();
            $check.toggle('on');
            $button.remove();
        }
        else {
            notie.alert(3, data.message, 3);
        }
    })
    .fail(function(jqXHR, textStatus) {
        notie.alert(3, "Request failed: " + textStatus, 3);
    });
});
</script>
