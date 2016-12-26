{% for attribute in configurableAttributes %}
<input type="hidden" name="configurable_attributes[]" value="{{ attribute.getId }}" />
{% endfor %}
<table class="table table-hover table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>SKU</th>
            {% for attribute in configurableAttributes %}
            <th>{{ attribute.getTitle }}</th>
            {% endfor %}
            {% if SETTING.s(REQUEST.vs(0)~'_configuration_price', 0)==1 %}<th>Price</th>{% endif %}
        </tr>
    </thead>
    <tbody>
        {% for configurableProduct in configurableProducts %}
        <tr>
            <td>{{ configurableProduct.getId }}</td>
            <td>{{ configurableProduct.getTitle }}
                <input type="hidden" name="configurable_product_ids[]" value="{{ configurableProduct.getId }}" />
            </td>
            <td>{{ configurableProduct.getSku }}</td>
            {% for attribute in configurableAttributes %}
            <td>{{ configurableProduct.attribute(attribute.getKey).name }}</td>
            {% endfor %}
            {% if SETTING.s(REQUEST.vs(0)~'_configuration_price', 0)==1 %}<td><input type="text" value="{{ configurableProduct.getPrice }}" /></td>{% endif %}
        </tr>
        {% endfor %}
    </tbody>
</table>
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
        $('#configurable-products').append(data);
        // Turn off model
        $('#modal-ajax').modal('toggle');
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
    e.preventDefault();
});
</script>
