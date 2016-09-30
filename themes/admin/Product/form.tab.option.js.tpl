<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/jQueryUI/jquery-ui.min.js"></script>
{% include 'Product/bundle.option.item.sort.js.tpl' %}
{% include 'Product/bundle.option.sort.js.tpl' %}
<script type="text/javascript">
// Add product option
var productOptionCount = 1;
$('.add-product-option').click(function(){
    // Clone from template
    var html = $('#product-option-template').clone();
    html.attr('id','product-option-'+productOptionCount).toggle();

    // Make iCheck
    var optionRequire = html.find('input.option-require');
    optionRequire.iCheck({
        checkboxClass: 'icheckbox_minimal-blue',
        radioClass: 'iradio_minimal-blue'
    });

    // Initialize data
    // Set option new value
    html.find('input[name="product_option_new[]"]').val(productOptionCount);
    // Set option new title name
    var title = html.find('input[name="product_option_new_title"]');
    title.attr('name',title.attr('name')+'_'+productOptionCount);
    // Set option new input type
    var inputType = html.find('select[name="product_option_new_input_type"]');
    inputType.attr('name',inputType.attr('name')+'_'+productOptionCount);
    // Change option require name
    optionRequire.attr('name',optionRequire.attr('name')+'_'+productOptionCount);

    $('#product_options .option-draggable').append(html);
    productOptionCount++;
});
// Remove an item in option
$('#product_options').on('click','.remove-item',function(){
    var removable = true;
    // If item is not new one, make ajax delete
    if($(this).data('id') > 0) {
        var url = '{{ MODULE_URL }}deleteoptionitem';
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
// Process select option input type
$('#product_options').on('change','.option-input-type',function(){
    var selectedGroup = $(this).find(':selected').data('type');
    // If user changed same group, no need to re-render
    if($(this).data('select')==1) {
        if($(this).data('group') == selectedGroup)
            return;
    }
    // Render option items
    var html = $('#product-option-input-type-template').
        find('.'+selectedGroup+'-option').clone();
    $(this).parents('.option-content').find('.product-option-items').html(html);
    // Change input name
    var input = html.find('input,select');
    var optionId = $(this).parents('.product-option').find('input[name="product_option_new[]"]').val();
    input.each(function(){
        var name = $(this).attr('name')+'_'+optionId;
        if($(this).attr('name')=='product_option_new_item') {
            $(this).val(1);
            $(this).attr('name',name+'[]');
        }
        else $(this).attr('name',name+'_1');
    });
    // Trigger first time selected
    if($(this).data('select')==0) {
        $(this).find('.not-selected').remove();
        $(this).data('select',1);
    }
    $(this).data('group',selectedGroup);
});
// Remove a product option
$('#product_options').on('click','.remove-option',function() {
    var removable = true;
    // If option is not new one, make ajax delete
    if($(this).data('id') > 0) {
        var url = '{{ MODULE_URL }}deleteoption';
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
    if(removable === true) $(this).parents('.product-option').remove();
});
// Add replaceLast prototype to String
if (!String.prototype.replaceLast) {
    String.prototype.replaceLast = function(find, replace) {
        var index = this.lastIndexOf(find);

        if (index >= 0) {
            return this.substring(0, index) + replace + this.substring(index + find.length);
        }

        return this.toString();
    };
}
// Add value to option
$('#product_options').on('click','.add-value',function(){
    var optionItemContainer = $(this).parents('.select-option').find('.option-item-container');
    var html =  optionItemContainer.find('tr:last-child').clone();
    html.find('input.reset').val("");
    optionItemContainer.append(html);

    // If this button is in the saved option
    if($(this).data('id') > 0) {
        var url = '{{ MODULE_URL }}addoptionitem';
        var price = html.find('input.price').val();
        var priceType = html.find('select.price-type').val();
        var sku = html.find('input.sku').val();

        $.post(url,{
            optionId: $(this).data('id'),
            price: price,
            priceType: priceType,
            sku: sku,
            order: optionItemContainer.length
        })
        .done(function(data){
            if(data.result == false) {
                notie.alert(3,data.message,3);
            }
            else {
                html.find('input,select').each(function(){
                    console.log(data.itemId);
                    $(this).data('id',data.itemId);
                });
            }
        })
        .fail(function(jqXHR, textStatus) {
            notie.alert(3, "Request failed: " + textStatus,3 );
        });
    }
    else { // In new option
        var hiddenItemId = html.find('.item-id');
        var currentId = hiddenItemId.val();
        var newId = parseInt(currentId)+1;
        hiddenItemId.val(newId);

        html.find('input,select').not('.item-id').each(function(){
            $(this).attr('name',$(this).attr('name').replaceLast('_'+currentId,'_'+newId));
        });
    }
});
// Processing option field auto save
// Radio types
$('input[type="radio"].product-option-field-autosave').on('ifChecked',function(e){
    $(this).change();
});
// Checkbox types
$('input[type="checkbox"].product-option-field-autosave').on('ifChecked ifUnchecked',function(e){
    if(e.type == 'ifChecked') $(this).val(1);
    else $(this).val(0);
    $(this).change();
});
// Trigger all change
$('.product-option-field-autosave').change(function(){
    var url = '{{ MODULE_URL }}updateoptionfield';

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
// Processing item auto save
// Checkbox types
$('input[type="checkbox"].product-option-item-autosave').on('ifChecked ifUnchecked',function(e){
    if(e.type == 'ifChecked') $(this).val(1);
    else $(this).val(0);
    $(this).change();
});
// Trigger all change
$('.product-option-item-autosave').change(function() {
    var url = '{{ MODULE_URL }}updateoptionitem';

    $.post(url,{
        pk: $(this).data('id'),
        name: $(this).data('fname'),
        value: $(this).val(),
        type: $(this).data('type')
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
$('.product-option-item-value-autosave').change(function() {
    var url = '{{ MODULE_URL }}updateoptionitemvalue';
    $.post(url,{
        pk: $(this).data('id'),
        name: $(this).data('fname'),
        value: $(this).val(),
        type: $(this).data('type')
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
</script>
