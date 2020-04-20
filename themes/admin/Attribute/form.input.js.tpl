<script>
{% if attributeSets is not empty %}
function loadAttributeItems($groupId) {
    $vsAdmin.blockPage();
    var $url = '{{ BASE_URL }}attribute/selectgroup/{{ MODULE_NAME|lower }}';

    $.get($url,{ groupId: $groupId })
    .done(function(data) {
        $("#list-attributes").html(data);
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
    $vsAdmin.unblockPage();
}
{% if attributeSets|length > 1 %}
$('#select-attribute-group').change(function() {
    loadAttributeItems($(this).val());
});
{% endif %}
{% endif %}
{% if attributeGroup is defined %}
$('.unplug-group').click(function() {
    var $btn = $(this);
    $vsAdmin.post('{{ BASE_URL }}attribute/unplugGroup', {
        data: {
            groupId: $(this).data('id'),
            objectType: '{{ attributeGroup.object.getModuleName }}',
            objectId: {{ attributeGroup.object.getId ?: 0 }}
        },
        success: function($response) {
            $($btn.data('container')).html($response.html);
        },
        fail: function($repsonse) {
            notie.alert(3, $repsonse.message, 3);
        }
    });
});

// Trigger date change
function saveValue($obj, $url, $value) {
    console.log($obj);
    $vsAdmin.post($url, {
        data: {
            objectType: '{{ attributeGroup.object.getModuleName }}',
            objectId: {{ attributeGroup.object.getId ?: 0 }},
            id: $obj.data('id'),
            value: $value
        },
        success: function($response) {
            if ($response.message != '') notie.alert(3, $response.message,3 );
        },
        fail: function($response) {
            notie.alert(3, $response.message, 3);
        }
    });
}

$('#list-attributes').on('select','.date-autosave',function(){
    var $rel = $(this).data('rel');
    var $value = $(this).val();
    var $url = '{{ BASE_URL }}attribute/saveDate';
    if($rel == 'time') {
        $value = $value + ' ' + $('#datetime-time-'+$(this).data('id')).val()+':00';
        $url = '{{ BASE_URL }}attribute/saveDatetime';
    }
    saveValue($(this),$url,$value);
});
$('#list-attributes').on('change','.time-autosave',function(){
    var $rel = $(this).data('rel');
    var $value = $(this).val();
    var $url = '{{ BASE_URL }}attribute/saveTime';
    if($rel == 'date') {
        $value = $('#datetime-date-'+$(this).data('id')).val()+' '+$value+':00';
        $url = '{{ BASE_URL }}attribute/saveDatetime';
    }
    saveValue($(this),$url,$value);
});

$('.attribute-autosave').on('ifChecked', function() {
    $(this).trigger('change');
});

$('.attribute-autosave').change(function(){
    var $url = '{{ BASE_URL }}attribute/saveValue';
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
