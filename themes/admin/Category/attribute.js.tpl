<script type="text/javascript">
{% if attributeSets is not empty %}
$('#select-attribute-group').change(function() {
    blockPage();

    var url = '{{ BASE_URL }}{{ BASE_ADMIN }}?vs=attribute/selectgroup';
    var group = $(this).val();

    $.get(url,{ groupId: group, tmpl: 'Category/attribute.items' })
    .done(function(data) {
        $("#list-attributes").html(data);
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
    unBlockPage();
});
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
$('.attribute-autosave').change(function(){
    var url = '{{ BASE_URL }}{{ BASE_ADMIN }}?vs=attribute/saveValue';
    $.post(url,{
        objectType: '{{ attributeGroup.object.getModuleName }}',
        objectId: {{ attributeGroup.object.getId }},
        id: $(this).data('id'),
        value: $(this).val()
    })
    .done(function(data) {
        if(data.status == false) {
            notie.alert(3, data.message,3 );
        }
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});

function rteChange(editor) {
    content = editor.getContent();
    var $textArea = $('#'+editor.id);
    $textArea.val(content);
    $textArea.change();
}
{% endif %}
</script>
