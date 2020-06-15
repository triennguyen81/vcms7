{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datatables/dataTables.bootstrap.css">
<style type="text/css">
.user-info dt, .user-info dd {
    float: left;
}
.user-info dt {
    width: 75px;
    font-weight: normal;
    font-style:italic;
    clear: both;
}
.order-action .btn-group { display: none; margin-top: 5px; }
#table-order tbody tr { height: 90px; }
tr:hover .btn-group { display: block; }

</style>
{% endblock %}
{% block header %}{% lang order_index_header = 'Quản lý đơn hàng' %} {% endblock %}
{% block body %}
{% include 'Order/filter.tpl' %}
<div class="col-md-12">
    <form id="form_multi_update_orders" action="{{ MODULE_URL }}MultiUpdate" method="post">
        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">{% lang order_list_title = 'Danh sách đơn hàng' %}</h3>
                {% if REQUEST.vs(1) != 'search' %}
                <div class="pull-right">
                    <div class="form-inline dataTables_length">
                        <label>{% lang order_time_to_refresh = 'Thời gian cập nhật đơn hàng' %} <input id="refresh" style="width: 70px;" class="form-control" type="number" value="{{ SETTING.s('order_list_refresh_time',60) }}" /> {% lang order_refresh_second = 'giây' %}</label>
                        {% if SETTING.s('order_allow_export',0) %}<a class="btn btn-info" title="{% lang order_export_excel = 'Xuất đơn hàng ra file Excel' %}" data-toggle="modal" data-target="#modal-export" href="#"><i class="fa fa-download"></i></a>{% endif %}
                    </div>
                </div>
                {% endif %}
            </div>
            <div class="box-body">
                <div class="table-responsive">
                    <table id="table-order" class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th><a title="{% lang global_sort = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}index&sort=id{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                    #</a></th>
                                <th>{% lang order_code = 'Mã đơn hàng' %}</th>
                                <th style="width: 320px;">{% lang order_user = 'Người đặt' %}</th>
                                <th>{% lang order_address = 'Địa chỉ' %}</th>
                                <th style="width: 100px;">{% lang order_total = 'Tổng cộng' %}</th>
                                <th>
                                    <a title="{% lang global_sort = 'Sắp xếp theo cột này' %}" href="{{ MODULE_URL }}index&sort=created_at{{ REQUEST.get('order') == '' ? '&order=desc' }}">
                                        {% lang order_date = 'Ngày đặt hàng' %}
                                    </a>
                                </th>
                                <th style="width: 150px;">
                                    {% lang order_action = 'Tác vụ' %}
                                </th>
                            </tr>
                        </thead>
                        <tbody id="order-data">
                            {% include 'Order/list.tpl' %}
                        </tbody>
                    </table>
                </div><!-- .table-responsive -->
            </div><!-- .box-body -->
            <div class="box-footer">
                {% include 'partials/paging.tpl' %}
            </div><!-- .box-footer -->
        </div>
    </form>
</div>
{% endblock %}
{% block custom_js %}
{% if SETTING.s('order_allow_export',0) %}{% include 'Order/export.form.tpl' %}{% endif %}
{% include 'partials/modal.confirm.tpl' %}
<script src="{{ VENDOR_THEME_URL }}x-editable/dist/bootstrap3-editable/js/bootstrap-editable.min.js"></script>
<script>
{% if (REQUEST.get('page') is empty or REQUEST.get('page') < 2) and REQUEST.vs(1) != 'search' %}
var $timer = setInterval(function(){ refreshOrder(); },$('#refresh').val()*1000);
$('#refresh').change(function(){
    clearInterval($timer);
    $timer = setInterval(function(){ refreshOrder(); },$('#refresh').val()*1000);
});
function refreshOrder() {
    var $url = "{{ MODULE_URL }}last";
    var $sort = "{{ REQUEST.get('sort') }}";
    var $order = "{{ REQUEST.get('order') }}";
    $.get($url,{ sort: $sort, order: $order })
    .done(function(data) {
        if(data.status == true) {
            $('#order-data').html(data.html);
        }
        else notie.alert(3, data.message,3 );
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
}
{% endif %}
$('#order-data').on('change','.order-status',function(){
    $vsAdmin.blockPage();

    var url = "{{ MODULE_URL }}updatestatus";
    var status = $(this).val();
    $.post(url,{ orderId: $(this).data('id'), value: $(this).val() })
    .done(function(data){
        if(data.status == true) {
            notie.alert(1,data.message, 3);
        }
        else notie.alert(3, data.message,3 );

        $vsAdmin.unblockPage();
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
        $vsAdmin.unblockPage();
    });
});
</script>
{% endblock custom_js %}
