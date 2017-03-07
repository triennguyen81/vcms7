<form id="frm-create-configurable-product" action="{{ MODULE_URL }}configurable/createproduct" method="post">
    <input type="hidden" name="attribute_group_id" value="{{ attributeGroup.getId }}" />
    {% for attribute in attributes %}
    <input type="hidden" name="attributes[]" value="{{ attribute.getId }}" />
    {% endfor %}
    <table class="table table-hover table-striped">
        <thead>
            <tr>
                <th>{% lang product_name = "Tên sản phẩm" %}</th>
                <th>{% lang product_sku = "Mã sản phẩn" %}</th>
                {% for attribute in attributes %}
                <th>{{ attribute.getTitle }}</th>
                {% endfor %}
            </tr>
        </thead>
        <tbody>
            {% for data in productData %}
            {% set loopIndex = loop.index0 %}
            <tr>
                <td>{{ data['title'] }}
                    <input type="hidden" name="products[{{ loopIndex }}][title]" value="{{ data['title'] }}" />
                </td>
                <td>{{ data['sku'] }}
                    <input type="hidden" name="products[{{ loopIndex }}][sku]" value="{{ data['sku'] }}" />
                </td>
                {% for attribute in attributes %}
                {% set attributeItem = attributeItems[data['attribute_'~attribute.getId]] %}
                <td>{{ attributeItem.getTitle }}
                    <input type="hidden" name="products[{{ loopIndex }}][attribute_{{ attribute.getId }}]" value="{{ attributeItem.getId }}" />
                </td>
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
<script type="text/javascript">
$('#frm-create-configurable-product').submit(function(e){
    var $url = $(this).attr('action');
    $.post($url, $(this).serialize())
    .done(function(data) {
        if($('#configurable-products').children().length > 0) {
            var $row = $(data).find('tbody').children();
            $('#table-configurable-product-body').append($row);
        }
        else {
            $('#configurable-products').append(data);
        }

        // Turn off model
        $('#modal-ajax').modal('toggle');
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
    e.preventDefault();
});
</script>
