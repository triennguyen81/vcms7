{% if attributes is not empty %}
<div class="row form-group">
    <div class="col-md-12">
        <label>{% lang attribute_list = "Danh sách thuộc tính" %}</label>
        <p class="help-block">{% lang product_configurable_choose_attribute = "Chọn danh sách thuộc tính dưới đây cho sản phẩm cấu hình" %}</p>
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
            <button type="submit" class="btn btn-info">{% lang global_btn_continue = "Tiếp tục" %}</button>
        </div>
    </div>
</div>
<script type="text/javascript">
$('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
    checkboxClass: 'icheckbox_minimal-blue',
    radioClass: 'iradio_minimal-blue'
});
// Hide the next button
$('#btn-review-container').hide();
// Handle attribute checked
$('.attribute').on("ifChecked ifUnchecked", function(e) {
    var $url = '{{ MODULE_URL }}configurable/attribute/'+$(this).val();
    if(e.type=='ifChecked') {
        $.get($url, $(".attribute-item-ids").serialize())
        .done(function(data){
            $('#attribute-items').append(data);
        })
        .fail(function( jqXHR, textStatus ) {
            notie.alert(3, "Request failed: " + textStatus, 3);
        });
    }
    else {
        $attributeId = $(this).val();
        $('#attribute-'+$attributeId).remove();
    }
});
</script>
{% endif %}
