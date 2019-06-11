<style type="text/css">
.modal-dialog {
    width: 80% !important;
}
</style>
{# Template called when click add user button #}
{% if users %}
<div class="row">
    <div class="col-md-12 form-group">{% include 'partials/paging.tpl' %}</div>
</div>
<form id="frm-add-users" action="{{ MODULE_URL }}selectlist" method="post">
    <input class="filter-input" type="hidden" name="template" value="{{ filters['template'] }}" />
<div class="row">
    <div class="col-md-12 form-group">
        <div class="pull-right">
            <button type="button" id="filter-btn" class="btn btn-default">{% lang user_filter_btn = 'Lọc' %}</button>
            <button class="btn btn-info" type="submit">{% lang user_add_selected = 'Thêm người dùng đã chọn' %}</button>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="row" id="filter" style="display:none;">
            <div class="col-md-4 form-group">
                <label>Họ Tên</label>
                <input value="{{ filters['search'] }}" name="search" type="text" class="filter-input form-control" placeholder="{% lang noedit user_filter_name_placeholder = 'Nhập vào họ tên người dùng' %}" />
            </div>
            <div class="col-md-8 form-group">
                <label>Ngày sinh:</label>
                <div class="col-md-12">
                    <div class="row">
                        Từ:
                        <select data-placeholder="dd" name="from_day" class="filter-input select2" style="width: 60px;">
                            <option></option>
                            {% for i in 1..31 %}
                            <option value="{{ i }}"{% if i==filters['from_day'] %} selected{% endif %}>{{ i }}</option>
                            {% endfor %}
                        </select>
                        /
                        <select data-placeholder="mm" name="from_month" class="filter-input select2" style="width: 60px;">
                            <option></option>
                            {% for i in 1..12 %}
                            <option value="{{ i }}"{% if i==filters['from_month'] %} selected{% endif %}>{{ i }}</option>
                            {% endfor %}
                        </select>
                        &nbsp; Đến:
                        <select data-placeholder="dd" name="to_day" class="filter-input select2" style="width: 60px;">
                            <option></option>
                            {% for i in 1..31 %}
                            <option value="{{ i }}"{% if i==filters['to_day'] %} selected{% endif %}>{{ i }}</option>
                            {% endfor %}
                        </select>
                        /
                        <select data-placeholder="mm" name="to_month" class="filter-input select2" style="width: 60px;">
                            <option></option>
                            {% for i in 1..12 %}
                            <option value="{{ i }}"{% if i==filters['to_month'] %} selected{% endif %}>{{ i }}</option>
                            {% endfor %}
                        </select>
                    </div>
                </div>
            </div>
            <div class="col-md-4 form-group">
                <label>Số lần mua hàng:</label>
                <div class="form-inline">
                    Từ:
                    <div class="input-group">
                        <input name="order_time_from" style="width: 70px;" type="text" class="filter-input vsnumber form-control" />
                        <span class="input-group-addon">lần</span>
                    </div>
                    Đến:
                    <div class="input-group">
                        <input name="order_time_to" style="width: 70px;" type="text" class="filter-input vsnumber form-control" />
                        <span class="input-group-addon">lần</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4 form-group">
                <label>Giá trị thanh toán:</label>
                <div class="form-inline">
                    Từ:
                    <div class="input-group">
                        <input name="paid_from" style="width: 100px;" type="text" class="filter-input vsnumber form-control" />
                        <span class="input-group-addon">đ</span>
                    </div>
                    Đến:
                    <div class="input-group">
                        <input name="paid_to" style="width: 100px;" type="text" class="filter-input vsnumber form-control" />
                        <span class="input-group-addon">đ</span>
                    </div>
                </div>
            </div>
            <div class="col-md-2 form-group">
                <label>Giao dịch trong thời gian:</label>
                <div class="form-inline">
                    <select name="order_within_month" class="select2" style="width: 100px;">
                        <option value="0">Bất kỳ</option>
                        {% for i in 1..12 %}
                        <option value="{{ i }}">{{ i }} tháng</option>
                        {% endfor %}
                    </select>
                </div>
            </div>
            <div class="col-md-2">
                <div class="col-md-12">&nbsp;</div>
                <button id="btn-apply-filter" type="button" class="btn btn-info">Áp dụng</button>
            </div>
        </div>
        <table id="treetable" class="table table-hover table-striped">
            <thead>
                <tr>
                    <th><input id="chkAllusers" name="chkAll" class="minimal" type="checkbox" /></th>
                    <th>ID</th>
                    <th>{% lang user_name = 'Tên người dùng' %}</th>
                    <th>{% lang user_gender = 'Giới tính' %}</th>
                    <th>{% lang user_birthday = 'Sinh nhật' %}</th>
                    <th>{% lang user_email = 'Email' %}</th>
                    <th>{% lang user_phone = 'Điện thoại' %}</th>
                </tr>
            </thead>
            <tbody>
            {% for key, row in users %}
                <tr>
                    {% hasperm 'nolock' 'product/edit' %}
                    <td>
                        <input name="chkId[]" class="minimal chkUser" type="checkbox" value="{{ row.getId }}">
                    </td>
                    {% endperm %}
                    <td>{{ row.getId }}</td>
                    <td>{{ row.getFirstName }} {{ row.getLastName }}</td>
                    <td>{{ row.getGenderText }}</td>
                    <td>{{ row.getBirthday|date('d/m/Y') }}</td>
                    <td>{{ row.getEmail }}</td>
                    <td>{{ row.getPhone }}</td>
                </tr>
            {% endfor %}
            </tbody>
        </table>
    </div>
</div>
<div class="row">
    <div class="col-md-12 form-group">
        <div class="pull-right">
            <button class="btn btn-info" type="submit">{% lang user_add_selected = 'Thêm người dùng đã chọn' %}</button>
        </div>
    </div>
</div>
</form>
<div class="row">
    <div class="col-md-12">
        {% include 'partials/paging.tpl' %}
    </div>
</div>
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric-min.js"></script>
<script>
$('.vsnumber').autoNumeric('init');
// Filter button process
$('#btn-apply-filter').click(function(){
    // Reset the vsnumber input mask
    $('.vsnumber').each(function(){
        $(this).val($(this).autoNumeric('get'));
    });

    var $filterInput = $('#frm-add-users').find('.filter-input');
    var $url = "{{ MODULE_URL }}selectlist&userContainerId={{ userContainerId }}&"+$filterInput.serialize();

    $.get($url)
    .done(function(data){
        $('#modal-ajax .modal-body').html(data);
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });

    return false;
});

$('#filter-btn').click(function(){
    $('#filter').toggle('slow');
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

// Add check all function while add related users
$vsAdmin.initCheckAll('#frm-add-users','#chkAllusers','.chkUser');
$vsAdmin.initCheck();
$vsAdmin.initSelect();

// Add selected related users
$('#frm-add-users').submit(function(e){
    var $url = $(this).attr('action');
    $vsAdmin.post($url, {
        data: $(this).serialize(),
        success: function($response) {
            $('#{{ userContainerId }}').append($response.html);
            // Turn off model
            $('#modal-ajax').modal('toggle');
        },
        fail: function($response) {
            notie.alert(3, $response.message, 3);
        }
    });
    e.preventDefault();
});
</script>
{% else %}
<div class="callout callout-info">
    <h4>{% lang user_select_list_empty = 'Không có người dùng nào để thực hiện yêu cầu của bạn' %}</h4>
    <p>{% lang user_select_list_hint = 'Có thể bạn chưa có người dùng nào đăng ký, hoặc bạn đã thêm hết toàn bộ người dùng' %}.</p>
</div>
{% endif %}
