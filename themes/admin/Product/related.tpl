{# Template called when click add related product button #}
{% if products %}
{% include 'partials/paging.tpl' %}
<form id="frm-add-related-product" action="{{ MODULE_URL }}related" method="post">
    <input type="hidden" name="addType" value="{{ addType }}" />
    <input type="hidden" name="productId" value="{{ productId }}" />
<div class="row">
    <div class="col-md-12 form-group">
        <div class="pull-right">
            <button class="btn btn-info" type="submit">{% lang product_add_selected_product = "Thêm sản phẩm đã chọn" %}</button>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <table id="treetable" class="table table-hover table-striped">
            <thead>
                <tr>
                    <th><input id="chkAllProducts" name="chkAll" class="minimal" type="checkbox" /></th>
                    <th>ID</th>
                    <th>{% lang global_image = 'Hình ảnh' %}</th>
                    <th>{% lang product_title = "Tên sản phẩm" %}</th>
                    <th>{% lang product_sku = "Mã sản phẩm" %}</th>
                    <th>{% lang product_type = "Loại" %}</th>
                    <th>{% lang product_price = "Giá bán" %}</th>
                    <th>{% lang product_quantity = "Số lượng" %}</th>
                </tr>
            </thead>
            <tbody>
            {% for key, row in products %}
                <tr>
                    {% hasperm 'nolock' 'product/edit' %}
                    <td>
                        <input name="chkId[]" class="minimal chkProduct" type="checkbox" value="{{ row.getId }}">
                    </td>
                    {% endperm %}
                    <td>{{ row.getId }}</td>
                    <td>
                        {% if listFiles[key].getImageUrl %}
                            <a href="{{ listFiles[key].getImageUrl }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ listFiles[key].getFileName }}" title="{% lang file_view_image = 'Xem hình đầy đủ' %}">
                                <img src="{{ listFiles[key].getImageThumbUrl(100, 90) }}" alt="{{ listFiles[key].getName }}" />
                            </a>
                        {% endif %}
                    </td>
                    <td><a href="#" data-name="title" class="editable-text" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:;">{{ row.getTitle }}</a></td>
                    <td>{{ row.getSku }}</td>
                    <td>{{ row.getTypeName }}</td>
                    <td style="text-align:right;">đ {{ row.getPrice|number_format(2) }}</td>
                    <td style="text-align:right;">{{ row.quantity }}</td>
                </tr>
            {% endfor %}
            </tbody>
        </table>
    </div>
</div>
<div class="row">
    <div class="col-md-12 form-group">
        <div class="pull-right">
            <button class="btn btn-info" type="submit">{% lang product_add_selected_product = "Thêm sản phẩm đã chọn" %}</button>
        </div>
    </div>
</div>
</form>
<div class="row">
    <div class="col-md-12">
        {% include 'partials/paging.tpl' %}
    </div>
</div>
<style type="text/css">
.modal-dialog {
    width: 80% !important;
}
</style>
<script type="text/javascript">
// Pagination trigger
$('.paginate_button a').on('click',function(){
    var url = $(this).attr('href');
    $.get(url)
    .done(function(data){
        $('#modal-ajax .modal-body').html(data);
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });;

    return false;
});

$('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
    checkboxClass: 'icheckbox_minimal-blue',
    radioClass: 'iradio_minimal-blue'
});

// Add check all function while add related products
$vsAdmin.initCheckAll('#frm-add-related-product','#chkAllProducts','.chkProduct');

// Add selected related products
$('#frm-add-related-product').submit(function(e){
    var url = $(this).attr('action');
    $.post(url, $(this).serialize())
    .done(function(data) {
        $('#related-product-items').append(data);
        // Turn off model
        $('#modal-ajax').modal('toggle');
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
    e.preventDefault();
});
</script>
{% else %}
<div class="callout callout-info">
    <h4>Không có sản phẩm để thêm vào làm sản phẩm liên quan</h4>
    <p>Có thể bạn chưa thêm sản phẩm nào vào hệ thống trước đó, hoặc bạn đã thêm hết toàn bộ sản phẩm vào làm sản phẩm liên quan.</p>
</div>
{% endif %}
