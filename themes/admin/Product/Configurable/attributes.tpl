{% if attributes is not empty %}
<div class="row form-group">
    <div class="col-md-12">
        <label>{% lang attribute_list = 'Danh sách thuộc tính' %}</label>
        <p class="help-block">{% lang product_configurable_choose_attribute = 'Chọn danh sách thuộc tính dưới đây cho sản phẩm cấu hình' %}</p>
    </div>
    {% for attribute in attributes %}
    <div class="col-md-4">
        <input type="{{ allowMultiple?'checkbox':'radio' }}" name="attributes[]" class="attribute minimal" value="{{ attribute.getId }}" /> {{ attribute.getTitle }}
    </div>
    {% endfor %}
</div>
<div id="attribute-items">
</div>
<div class="row" id="btn-review-container">
    <div class="col-md-12">
        <div class="pull-right">
            <button type="submit" class="btn btn-info">{% lang global_btn_continue = 'Tiếp tục' %}</button>
        </div>
    </div>
</div>
<script>
$('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
    checkboxClass: 'icheckbox_minimal-blue',
    radioClass: 'iradio_minimal-blue'
});
// Hide the next button
$('#btn-review-container').hide();
// Handle attribute checked
$('.attribute').on('ifChecked ifUnchecked', function(e) {
    if(e.type=='ifChecked') {
        $vsAdmin.post('{{ MODULE_URL }}configuration/attribute', {
            data: { 
                attribute_id: $(this).val(), 
                attribute_item_ids: $('.attribute-item-ids').serialize() 
            },
            success: function($response) {
                $('#attribute-items').append($response.html);
            },
            fail: function($response) {
                notie.alert(3, $response.message, 3);
            }
        });
    }
    else {
        $attributeId = $(this).val();
        $('#attribute-'+$attributeId).remove();
    }
});
</script>
{% endif %}
