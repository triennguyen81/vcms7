{# Template called when click add related business button #}
{% if businesses is not empty %}
{% include 'partials/paging.tpl' %}
<form id="frm-add-businesses" action="{{ MODULE_URL }}selectlist" method="post">
<div class="row">
    <div class="col-md-12 form-group">
        <div class="pull-right">
            <button class="btn btn-info" type="submit">{% lang business_add_selected_business = "Thêm doanh nghiệp đã chọn" %}</button>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="row">
            <div class="col-md-4">
                <input value="{{ filters['search'] }}" name="search" type="text" class="filter-input form-control" placeholder="{% lang noedit business_filter_title_placeholder="Nhập vào tên doanh nghiệp" %}" />
            </div>
            {% if modules|length > 0 %}
            <div class="col-md-2">
                <select name="module" class="filter-input form-control select2">
                    <option value="0">{% lang business_module_all = "Tất cả nội dung" %}</option>
                    {% for module in modules %}
                    <option value="{{ module.getClass }}"{% if filters['module']==module.getClass %} selected{% endif %}>{{ module.getName }}</option>
                    {% endfor %}
                </select>
            </div>
            {% endif %}
            <div class="col-md-1">
                <button id="btn-filter" type="button" class="btn btn-default">{% lang business_filter_btn = "Tìm" %}</button>
            </div>
        </div>
        <table id="treetable" class="table table-hover table-striped">
            <thead>
                <tr>
                    <th><input id="chkAllBusinesses" name="chkAll" class="minimal" type="checkbox" /></th>
                    <th>ID</th>
                    <th>{% lang global_image = 'Hình ảnh' %}</th>
                    <th>{% lang business_title = "Tên doanh nghiệp" %}</th>
                    <th>{% lang business_phone = "Điện thoại" %}</th>
                    <th>{% lang business_email = "Email" %}</th>
                    <th>{% lang business_created_at = 'Thời gian tạo' %}</th>
                </tr>
            </thead>
            <tbody>
            {% for key, row in businesses %}
                <tr>
                    {% hasperm 'nolock' 'business/edit' %}
                    <td>
                        <input name="chkId[]" class="minimal chkBusiness" type="checkbox" value="{{ row.getId }}">
                    </td>
                    {% endperm %}
                    <td>{{ row.getId }}</td>
                    <td>
                        {% if FILE.getFeatured(row) is defined %}
                            <a href="{{ FILE.getFeatured(row).getURL }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ FILE.getFeatured(row).file.getFileName }}" title="{% lang file_view_image = 'Xem hình đầy đủ' %}">
                                <img src="{{ FILE.getFeatured(row).getThumbURL(100, 90) }}" alt="{{ FILE.getFeatured(row).file.getName }}" />
                            </a>
                        {% endif %}
                    </td>
                    <td>
                        <a href="#" data-name="title" class="editable-text" data-type="text" data-pk="{{ row.getId }}" data-value="{{ row.getTitle }}" data-url="{{ MODULE_URL }}updateField" href="javascript:;">{{ row.getName }}</a>
                        <p class="help-block">{{ row.getAddress }}</p>
                    </td>
                    <td>{{ row.getPhone }}</td>
                    <td>{{ row.getEmail }}</td>
                    <td>{{ row.getCreatedAt|date('d/m/Y H:i:s') }}</td>
                </tr>
            {% endfor %}
            </tbody>
        </table>
    </div>
</div>
<div class="row">
    <div class="col-md-12 form-group">
        <div class="pull-right">
            <button class="btn btn-info" type="submit">{% lang business_add_selected_business = "Thêm doanh nghiệp đã chọn" %}</button>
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
// Filter button process
$('#btn-filter').click(function(){
    var $filterInput = $('#frm-add-businesses').find('.filter-input');
    var $url = "{{ MODULE_URL }}selectlist&containerId={{ containerId }}&"+$filterInput.serialize();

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

// Add check all function while add related businesses
$vsAdmin.initCheckAll('#frm-add-businesses','#chkAllBusinesses','.chkBusiness');
// initVSSelect();

// Add selected related businesses
$('#frm-add-businesses').submit(function(e){
    var url = $(this).attr('action');
    $.post(url, $(this).serialize())
    .done(function(data) {
        $('#{{ containerId }}').append(data);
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
    <h4>{% lang business_select_list_empty = "Không có doanh nghiệp nào để thực hiện yêu cầu của bạn" %}</h4>
    <p>{% lang business_select_list_hint = "Có thể bạn chưa thêm doanh nghiệp nào vào hệ thống trước đó, hoặc bạn đã thêm hết toàn bộ doanh nghiệp" %}.</p>
</div>
{% endif %}
