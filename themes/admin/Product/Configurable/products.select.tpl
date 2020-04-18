{# 
    This page display list of products specified by attribute group & attributes 
    for manually add to parent product.
#}
{% if products is empty %}
<div class="alert alert-info alert-dismissible">
	<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
	<h4><i class="icon fa fa-warning"></i>Không có sản phẩm nào</h4>
	<p>
        Không tìm thấy sản phẩm với các thuộc tính tương ứng.
        Vui lòng <b>chọn thuộc tính cho sản phẩm</b> trong phần <a href="{{ MODULE_URL }}product"><b>Quản lý sản phẩm</b></a> trước khi dùng chức năng này.
        Các thuộc tính được chỉ định: {% for attribute in attributes %}{{ attribute.getTitle }}{{ not loop.last?', '}}{% endfor %}
    </p>
</div>
{% else %}
<form id="frm-manual-add" action="{{ MODULE_URL }}configuration/manualadd" method="post">
    <input type="hidden" name="parent_product_id" value="{{ parentProduct.getId }}">
    {% for attribute in attributes %}
    <input type="hidden" name="configuration[attributes][]" value="{{ attribute.getId }}">
    {% endfor %}
    <div class="row">
        <div class="col-md-12 form-group">
            <div class="pull-right">
                <button class="btn btn-info" type="submit">{% lang product_add_selected_product = 'Thêm sản phẩm đã chọn' %}</button>
            </div>
        </div>
    </div>
    {% include 'partials/ajax.messagebox.tpl' %}
    <table id="treetable" class="table table-hover table-striped">
        <thead>
            <tr>
                <th><input id="chkAllProducts" name="chkAll" class="minimal" type="checkbox" /></th>
                <th>ID</th>
                <th>{% lang global_image = 'Hình ảnh' %}</th>
                <th>{% lang product_title = 'Tên sản phẩm' %}</th>
                <th>{% lang product_sku = 'Mã sản phẩm' %}</th>
                <th>{% lang product_type = 'Loại' %}</th>
                <th>{% lang product_price = 'Giá bán' %}</th>
                <th>{% lang product_quantity = 'Số lượng' %}</th>
            </tr>
        </thead>
        <tbody>
        {% for key, row in products %}
            <tr>
                {% hasperm 'nolock' 'product/edit' %}
                <td>
                    <input name="product_ids[]" class="minimal chkProduct" type="checkbox" value="{{ row.getId }}">
                </td>
                {% endperm %}
                <td>{{ row.getId }}</td>
                <td>
                    <a href="{{ FILE.getFeatured(row).getURL }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ productImgs[key].getFileName }}" title="{% lang file_view_image = 'Xem hình đầy đủ' %}">
                        <img src="{{ FILE.getFeatured(row).getThumbURL(100, 90) }}" alt="{{ FILE.getFeatured(row).file.getTitle }}" />
                    </a>
                </td>
                <td><a href="#" data-name="title" class="editable-text" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:;">{{ row.getTitle }}</a></td>
                <td>{{ row.getSku }}</td>
                <td>{{ row.getTypeName }}</td>
                <td style="text-align:right;">đ {{ row.sellPrice|number_format(2) }}</td>
                <td style="text-align:right;">{{ row.quantity }}</td>
            </tr>
        {% endfor %}
        </tbody>
    </table>
</form>
<script>
$vsAdmin.initCheckAll('#frm-manual-add', '#chkAllProducts', '.chkProduct');
$('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
    checkboxClass: 'icheckbox_minimal-blue',
    radioClass: 'iradio_minimal-blue'
});

$('#frm-manual-add').submit(function($e) {
    $e.preventDefault();
    $vsAdmin.post($(this).attr('action'), {
        data: $(this).serialize(),
        success: function($response) {
            {% if parentProduct.getId %}$('#configurable-products').html($response.html);
            {% else %}$('#configuration-body').append($response.html);{% endif %}
            $('#modal-ajax').modal('toggle');
        },
        fail: function($response) {
            $('#ajax-error-msg').html($response.message);
            $('#ajax-error').show('slow');
        }
    });
});
</script>
{% endif %}