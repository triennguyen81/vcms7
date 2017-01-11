<script type="text/javascript">
{% if data.getId %}
$('body').on('ifChecked ifUnchecked','.category-autosave',function(e){
    var $type = '{{ data.getModuleName }}';
    var $categoryId = $(this).data('id');
    var $id = '{{ data.getId }}';
    var $url = '{{ BASE_URL }}{{ BASE_ADMIN}}?vs=category/';
    if(e.type=='ifChecked') $url += 'addobject';
    else $url += 'removeobject';
    $.post($url,{type: $type, categoryId: $categoryId, id: $id })
    .done(function(data){
        if(data.status==false) {
            notie.alert(3, data.message, 3);
        }
    })
    .fail(function(jqXHR, textStatus) {
        notie.alert(3, "Request failed: " + textStatus, 3);
    });
});
{% endif %}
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
    var $url = "{{ BASE_URL }}{{ BASE_ADMIN }}?vs=category/children{{ categoryString|raw }}";
    var $button = $(this);
    $.get($url, {id: $id, level: $level, catprefix: '{{ catprefix }}'{% if data.getId %}, itemId: {{ data.getId }}{% endif %} })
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
