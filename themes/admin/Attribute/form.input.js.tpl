<script type="text/javascript">
{% if attributeSets is not empty %}
function loadAttributeItems($groupId) {
    blockPage();
    var $url = '{{ BASE_URL }}{{ BASE_ADMIN }}?vs=attribute/selectgroup/{{ MODULE_NAME|lower }}';

    $.get($url,{ groupId: $groupId })
    .done(function(data) {
        $("#list-attributes").html(data);
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
    unBlockPage();
}
{% if attributeSets|length > 1 %}
$('#select-attribute-group').change(function() {
    loadAttributeItems($(this).val());
});
{% else %}
    loadAttributeItems({{ (attributeSets|first).getId }});
{% endif %}
{% endif %}
{% if attributeGroup is defined %}
$('.unplug-group').click(function() {
    var url = '{{ BASE_URL }}{{ BASE_ADMIN }}?vs=attribute/unplugGroup';
    $.post(url,{
        groupId: $(this).data('id'),
        objectType: '{{ attributeGroup.object.getModuleName }}',
        objectId: {{ attributeGroup.object.getId }}
    })
    .done(function(data) {
        if(data.status == false) {
            notie.alert(3, data.message,3 );
        }
        else {
            $('#product_attributes').html(data.html);
        }
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});
// Trigger date change
function saveValue($obj, $url, $value) {
    $.post($url, {
        objectType: '{{ attributeGroup.object.getModuleName }}',
        objectId: {{ attributeGroup.object.getId }},
        id: $obj.data('id'),
        value: $value
    })
    .done(function(data) {
        if(data.status == false) {
            notie.alert(3, data.message,3 );
        }
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
}
$('#list-attributes').on('select','.date-autosave',function(){
    var $rel = $(this).data('rel');
    var $value = $(this).val();
    var $url = '{{ BASE_URL }}{{ BASE_ADMIN }}?vs=attribute/saveDate';
    if($rel == 'time') {
        $value = $value + ' ' + $('#datetime-time-'+$(this).data('id')).val()+':00';
        $url = '{{ BASE_URL }}{{ BASE_ADMIN }}?vs=attribute/saveDatetime';
    }
    saveValue($(this),$url,$value);
});
$('#list-attributes').on('change','.time-autosave',function(){
    var $rel = $(this).data('rel');
    var $value = $(this).val();
    var $url = '{{ BASE_URL }}{{ BASE_ADMIN }}?vs=attribute/saveTime';
    if($rel == 'date') {
        $value = $('#datetime-date-'+$(this).data('id')).val()+' '+$value+':00';
        $url = '{{ BASE_URL }}{{ BASE_ADMIN }}?vs=attribute/saveDatetime';
    }
    saveValue($(this),$url,$value);
});
$('.attribute-autosave').change(function(){
    var $url = '{{ BASE_URL }}{{ BASE_ADMIN }}?vs=attribute/saveValue';
    saveValue($(this),$url,$(this).val());
});

function rteChange(editor) {
    content = editor.getContent();
    var $textArea = $('#'+editor.id);
    $textArea.val(content);
    $textArea.change();
}
{% endif %}
</script>
