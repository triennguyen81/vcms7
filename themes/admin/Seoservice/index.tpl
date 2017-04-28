{% extends 'layout.tpl' %}
{% block custom_css %}
<style>
.client-website {
    border: 1px solid #ccc;
    padding: 5px;
    margin: 10px 0px;
    background: #efefef;
}
</style>
{% endblock %}
{% block header %}{% lang seoservice_index_header = "Quản lý dịch vụ SEO" %} {% endblock %}
{% block body %}
<div class="col-md-12">
    <form action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang seoservice_client_list = "Danh sách khách hàng" %}</h3>
            <div class="pull-right">
                <a href="{{ MODULE_URL }}create" class="btn btn-primary"><i class="fa fa-plus"></i> {% lang seoservice_btn_create_quotation = "Tạo báo giá mới" %}</a>
            </div>
        </div>
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th style="width: 20px"><input name="chkAll" class="minimal" type="checkbox"></th>
                    <th>{% lang seoservice_client_name = "Tên khách hàng" %}</th>
                    <th>{% lang seoservice_client_email = "Email" %}</th>
                    <th>{% lang seoservice_client_phone = "Điện thoại" %}</th>
                    <th style="width: 40px">{% lang rest_edit_action = "Sửa" %}</th>
                    <th style="width: 40px">{% lang rest_delete_action = "Xoá" %}</th>
                </tr>
                {% for item in items %}
                <tr>
                    <td>
                        <input name="chkId[]" class="minimal chk_file_types_item" type="checkbox" value="{{ menu.getId }}">
                    </td>
                    <td>{{ item.getName }}</td>
                    <td>{{ item.getEmail }}</td>
                    <td>{{ item.getPhone }}</td>
                    <td><a title="{% lang noedit rest_edit_title = "Chỉnh sửa thông tin" %}" href="{{ MODULE_URL }}edit/{{ item.getId() }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                    <td><a title="{% lang noedit rest_delete_title = "Xoá REST này" %}" data-objact="delete" data-objname="{{ item.getName }}" data-objid="{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                </tr>
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            <div class="btn-group">
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_button_delete_title = "Xóa hết các mục đã chọn" %}"><i class="fa fa-remove"></i> {% lang global_button_delete = "Xóa" %}</button>
            </div>
        </div>
    </div><!-- .box-info -->
    </form>
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
<script type="text/javascript">
/* Add website to client */
var $websiteIndex = 0;
$('#add-website-btn').click(function(){
    var $website = $('<div class="client-website"></div>');
    $('#website-container').append($website);
    $website.append('<input type="hidden" name="website['+$websiteIndex+'][name]" value="' + $('#website-name').val() + '" />');
    $website.append('<input type="hidden" name="website['+$websiteIndex+'][domain]" value="' + $('#website-domain').val() + '" />');
    $website.append('<a href="javascript:void(0);" class="btn btn-xs btn-danger remove-btn"><i class="fa fa-close"></i></a>&nbsp;<a href="'+ $('#website-address').val() +'" target="_blank">'+ $('#website-name').val() +'</a>');
    $('#frm-add-website')[0].reset();
    $('#modal-website').modal('toggle');
    $websiteIndex++;
});

$('#website-container').on('click','.remove-btn',function(){
    $(this).parent().remove();
});
</script>
{% include 'partials/setStatus.tpl' %}
{% endblock %}
