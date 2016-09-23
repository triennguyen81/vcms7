<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/jQueryUI/jquery-ui.min.js"></script>
{% include 'Product/bundle.option.item.sort.js.tpl' %}
{% include 'Product/bundle.option.sort.js.tpl' %}
<script type="text/javascript">
// Add bundle option
var count = 1;
$('#bundle-add-option').click(function(){
    // Clone from template
    var html = $('#bundle-option-template').clone();
    html.attr('id','bundle-option-'+count).toggle();

    // Make iCheck
    var optionRequire = html.find('input.option-require');
    optionRequire.iCheck({
        checkboxClass: 'icheckbox_minimal-blue',
        radioClass: 'iradio_minimal-blue'
    });

    // Initialize data
    // Set option new value
    html.find('input[name="option_new[]"]').val(count);
    // Set option new title name
    var title = html.find('input[name="option_new_title"]');
    title.attr('name',title.attr('name')+'_'+count);
    // Set option new input type
    var inputType = html.find('select[name="option_new_input_type"]');
    inputType.attr('name',inputType.attr('name')+'_'+count);
    // Change option require name
    optionRequire.attr('name',optionRequire.attr('name')+'_'+count);
    // Change product url
    var btnAddProduct = html.find('.add-product');
    var url = btnAddProduct.data('url')+"/"+count;
    btnAddProduct.data('url',url);
    btnAddProduct.data('newid',count);

    $('.option-draggable').append(html);
    count++;
});
// Trigger add product function
$('#product_bundle').on('click','.add-product',function(){
    if($(this).data('newid') > 0) {
        var itemIds = $('#bundle-option-'+$(this).data('newid'))
        .find('input[name="option_item_'+$(this).data('newid')+'[]"]');
        if(itemIds.length > 0) {
            $(this).data('params','&'+itemIds.serialize());
        }
    }
    if($(this).data('id') > 0) {
        var itemIds = $('#bundle-option-saved-'+$(this).data('id'))
        .find('input[name="option_item_saved_'+$(this).data('id')+'[]"]');
        if(itemIds.length > 0) {
            $(this).data('params','&'+itemIds.serialize());
        }
    }
});
// Remove an item in option
$('#product_bundle').on('click','.remove-item',function(){
    var removable = true;
    // If item is not new one, make ajax delete
    if($(this).data('id') > 0) {
        var url = '{{ MODULE_URL }}deletebundleoptionitem';
        $.get(url, { itemid: $(this).data('id') })
        .done(function(data){
            if(data.result != true) {
                notie.alert(3, data.message, 3);
                removable = false;
            }
        })
        .fail(function( jqXHR, textStatus ) {
            notie.alert(3, "Request failed: " + textStatus,3 );
            removable = false;
        });
    }
    // Remove html
    if(removable === true) $(this).parents('tr').remove();
});

// Remove a bundle option
$('#product_bundle').on('click','.remove-option',function() {
    var removable = true;
    // If option is not new one, make ajax delete
    if($(this).data('id') > 0) {
        var url = '{{ MODULE_URL }}deletebundleoption';
        $.get(url, { optionid: $(this).data('id') })
        .done(function(data){
            if(data.result != true) {
                notie.alert(3, data.message, 3);
                removable = false;
            }
        })
        .fail(function( jqXHR, textStatus ) {
            notie.alert(3, "Request failed: " + textStatus,3 );
            removable = false;
        });
    }
    // Remove html
    if(removable === true) $(this).parents('.bundle-option').remove();
});

// Processing option field auto save
// Radio types
$('input[type="radio"].option-field-autosave').on('ifChecked',function(e){
    $(this).change();
});
// Checkbox types
$('input[type="checkbox"].option-field-autosave').on('ifChecked ifUnchecked',function(e){
    if(e.type == 'ifChecked') $(this).val(1);
    else $(this).val(0);
    $(this).change();
});
// Trigger all change
$('.option-field-autosave').change(function(){
    var url = '{{ MODULE_URL }}updatebundleoptionfield';

    $.post(url,{
        pk: $(this).data('id'),
        name: $(this).data('fname'),
        value: $(this).val()
    })
    .fail(function(jqXHR, textStatus) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});
// Processing item auto save
// Checkbox types
$('input[type="checkbox"].option-item-autosave').on('ifChecked ifUnchecked',function(e){
    if(e.type == 'ifChecked') $(this).val(1);
    else $(this).val(0);
    $(this).change();
});
// Trigger all change
$('.option-item-autosave').change(function() {
    var url = '{{ MODULE_URL }}updatebundleoptionitem';

    $.post(url,{
        pk: $(this).data('id'),
        name: $(this).data('fname'),
        value: $(this).val()
    })
    .done(function(data){
        if(data.status == 'error') {
            notie.alert(3,data.msg,3);
        }
    })
    .fail(function(jqXHR, textStatus) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});

// Process before sumitting
$('#frm').submit(function(){
    // Remove template
    $('#bundle-option-template').remove();
});
</script>
