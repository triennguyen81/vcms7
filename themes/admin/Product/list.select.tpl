{# Template called when click add related product button #}
{% if products %}
{% include 'partials/paging.tpl' %}
<form id="frm-add-products" action="{{ MODULE_URL }}selectlist" method="post">
<input id="type_list" type="hidden" name="type_list" value="{{ type_list }}">
<div class="row">
    <div class="col-md-12 form-group">
        <div class="pull-right">
            <button class="btn btn-info" type="submit">{% lang product_add_selected_product = 'Thêm sản phẩm đã chọn' %}</button>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="row">
            <div class="col-md-4">
                <input value="{{ filters['search'] }}" name="search" type="text" class="filter-input form-control" placeholder="{% lang noedit product_filter_title_placeholder="Nhập vào tiêu đề hoặc mã sản phẩm" %}" />
            </div>
            <div class="col-md-3">
                <select name="categories[]" class="filter-input select2" style="width:100%">
                    <option value="0">{% lang noedit product_filter_all_categories = 'Tất cả danh mục' %}</option>
                    {% for category in categories %}
                    <option value="{{ category.getId }}"{% if category.getId in filters['categories'] %} selected{% endif %}>{{ category.getTitle }}</option>
                    {% endfor %}
                </select>
            </div>
            <div class="col-md-2">
                <input value="{{ filters['min_price'] }}" name="min_price" type="text" class="vsnumber filter-input form-control" placeholder="{% lang product_filter_min_price = 'Giá tối thiểu' %}" />
            </div>
            <div class="col-md-2">
                <input value="{{ filters['min_quantity'] }}" name="min_quantity" type="text" class="vsnumber filter-input form-control" placeholder="{% lang product_filter_min_quantity = 'Số lượng tối thiểu' %}" />
            </div>
            <div class="col-md-1">
                <button id="btn-filter" type="button" class="btn btn-default">{% lang product_filter_btn = 'Lọc' %}</button>
            </div>
        </div>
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
                        <input name="chkId[]" class="minimal chkProduct" type="checkbox" value="{{ row.getId }}">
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
    </div>
</div>
<div class="row">
    <div class="col-md-12 form-group">
        <div class="pull-right">
            <button class="btn btn-info" type="submit">{% lang product_add_selected_product = 'Thêm sản phẩm đã chọn' %}</button>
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
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric-min.js"></script>
<script>
$('.vsnumber').autoNumeric('init');
// Filter button process
$('#btn-filter').click(function(){
    // Reset the vsnumber input mask
    $('.vsnumber').each(function(){
        $(this).val($(this).autoNumeric('get'));
    });

    var $filterInput = $('#frm-add-products').find('.filter-input');
    var $url = "{{ MODULE_URL }}selectlist&containerId={{ containerId }}&"+$filterInput.serialize();
    var $type_list = $('input[name=type_list]').val();
    if(typeof $type_list !== 'undefined') {
        var $para = '&type_list=';
        $para +=$type_list;
        $url += $para;
    }
    $.get($url)
    .done(function(data){
        $('#modal-ajax .modal-body').html(data);
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });

    return false;
});

// Pagination trigger
$('.paginate_button a').on('click',function(){
    var url = $(this).attr('href');
    var $type_list = $('input[name=type_list]').val();
    if(typeof $type_list !== 'undefined') {
        var $para = '&type_list=';
        $para +=$type_list;
        url += $para;
    }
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
$vsAdmin.initCheckAll('#frm-add-products','#chkAllProducts','.chkProduct');
$vsAdmin.initSelect();
// Add selected related products
$('#frm-add-products').submit(function(e){
    var url = $(this).attr('action');
    if ($('#type_list').val()==1) {
        $("input.chkProduct:checkbox").each(function () {
            if($(this).is(':checked')){
                $(this).prop('checked', false);
            }
            else{
                $(this).prop('checked', true);
            }
            
        });
    }
    
    $.post(url, $(this).serialize())
    .done(function(data) {
        $('#{{ containerId }}').append(data);
        // Turn off model
        $('#modal-ajax').modal('toggle');
        initSelectProduct();
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
    e.preventDefault();
});
</script>
{% else %}
<div class="callout callout-info">
    <h4>{% lang product_select_list_empty = 'Không có sản phẩm nào để thực hiện yêu cầu của bạn' %}</h4>
    <p>{% lang product_select_list_hint = 'Có thể bạn chưa thêm sản phẩm nào vào hệ thống trước đó, hoặc bạn đã thêm hết toàn bộ sản phẩm vào làm sản phẩm' %}.</p>
</div>
{% endif %}
