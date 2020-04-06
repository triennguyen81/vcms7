{% if productData is empty %}
<div class="callout callout-info">
    <h4>{% lang product_configurable_empty = 'Không có sản phẩm' %}</h4>
    <p>{% lang product_configurable_empty_hint = 'Có lỗi xảy ra trong quá trình tạo sản phẩm. Vui lòng thử lại.' %}.</p>
</div>
{% else %}
<form id="frm-create-configurable-product" action="{{ MODULE_URL }}configuration/addproducts" method="post">
    <input type="hidden" name="product_title" value="{{ productTitle }}" />
    <input type="hidden" name="product_sku" value="{{ productSku }}" />
    <input type="hidden" name="attribute_group" value="{{ attributeGroup.getId }}" />
    {% for attribute in attributes %}
    <input type="hidden" name="attributes[]" value="{{ attribute.getId }}" />
    {% endfor %}
    {% for attributeItem in attributeItems %}
    <input type="hidden" name="attribute_{{ attributeItem.getAttributeId }}[]" value="{{ attributeItem.getId }}" />
    {% endfor %}
    <table class="table table-hover table-striped">
        <thead>
            <tr>
                <th>Name</th>
                <th>SKU</th>
                {% for attribute in attributes %}
                <th>{{ attribute.getTitle }}</th>
                {% endfor %}
            </tr>
        </thead>
        <tbody>
            {% for data in productData %}
            {% set loopIndex = loop.index0 %}
            <tr>
                <td>{{ data['title'] }}</td>
                <td>{{ data['sku'] }}</td>
                {% for attribute in attributes %}
                {% set attributeItem = attributeItems[data['attribute_'~attribute.getId]] %}
                <td>{{ attributeItem.getTitle }}</td>
                {% endfor %}
            </tr>
            {% endfor %}
        </tbody>
    </table>
    <div class="row">
        <div class="col-md-12">
            <div class="pull-right">
                <button type="submit" class="btn btn-info">Thêm vào cấu hình</button>
            </div>
        </div>
    </div>
</form>
<style type="text/css">
.modal-dialog {
    width: 80% !important;
}
</style>
<script>
// Trigger form submit
$('#frm-create-configurable-product').submit(function($e){
    $e.preventDefault();

    var $url = $(this).attr('action');
    $vsAdmin.post($url, {
       data: $(this).serialize(),
       success: function($response) {
            // If there's products
            $('#configurable-products').html($response.html);
            {# $('#btn-manual').show(); #}
            // Turn off model
            $('#modal-ajax').modal('toggle');
       },
       fail: function($response) {
           notie.alert(3, $response.message, 3);
           $('#modal-ajax').modal('toggle');
       }
    });
});
</script>
{% endif %}
