{% extends 'layout.tpl' %}
{% block custom_css %}

{% if promotion.typeEntity.getType == constant("VSPromotionCouponCodeType::MULTI_CODE") %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datatables/jquery.dataTables.min.css">
{% endif %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/timepicker/bootstrap-timepicker.min.css">
<style type="text/css">
#code-container {
    border: 1px solid #ccc;
    padding: 5px;
    background: #efefef;
}

#code-container input {
    text-align: center;
    font-size: 20px;
    font-weight: bold;
}

</style>
{% include 'Product/list.products.css.tpl' %}
{% include 'User/list.users.css.tpl' %}
{% endblock %}
{% block header %}
{{ LANG.t(REQUEST.vs(0) ~ '_header', 'Quản lý chương trình') }}
{% endblock %}
{% block body %}
<div class="col-md-12">
    <!-- Default box -->
    <form id="frm-promotion" name="frm" role="form" action="{{ MODULE_URL }}save/{{ promotion.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="{{ promotion.getId }}" />
        <div class="box">
            <div class="box-header with-border">
                {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i> {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
                <h3 class="box-title">
                {% if not edit %}{% lang promotion_create_title = 'Tạo chương trình mới' %}
                {% else %}{% lang promotion_edit_title = 'Chỉnh sửa chương trình: ' %} <b>{{ promotion.getTitle }}</b>{% endif %}
            </h3>
                <div id="sticker" class="pull-right">
                    <div class="btn-group pull-right">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang promotion_save = 'Lưu' %}</button>
                        <button type="button" name="cancel" class="btn btn-default" onclick="location.href='{{ MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'"><i class="fa fa-close"></i> {% lang promotion_cancel = 'Bỏ qua' %}</button>
                    </div>
                </div>
            </div>
            <!-- .box-header -->
            <div class="box-body">

                <div class="nav-tabs-custom">
                    <ul class="nav nav-tabs">
                        <li class="active">
                            <a href="#info" data-toggle="tab">{% lang promotion_info = 'Thông tin chương trình' %}</a>
                        </li>
                        <li>
                            <a href="#content" data-toggle="tab">{% lang promotion_content = 'Nội dung chi tiết' %}</a>
                        </li>
                    </ul>

                    <div class="tab-content" >
                        {% include 'Promotion/form.tab.info.tpl' %}
                        {% include 'Promotion/form.tab.content.tpl' %}
                    </div>
                 </div>
            </div>
            <!-- /.box-body -->
        </div><!-- /.box -->
    </form>

    {% if promotion is defined and promotion.typeEntity.getType == constant("VSPromotionCouponCodeType::MULTI_CODE") %}
        {% include 'Promotion/index.code.tpl' %}
    {% endif %}
</div><!-- .col-md-12 -->
{% endblock %}

{% block custom_js %}

{% if promotion.typeEntity.getType == constant("VSPromotionCouponCodeType::MULTI_CODE") %}
{% include 'partials/editable.tpl' %}
<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datatables/jquery.dataTables.min.js" type="text/javascript"></script>
{#<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datatables/dataTables.bootstrap.min.js" type="text/javascript"></script>#}
<script type="text/javascript">
$(document).ready(function() {
    $('#couponCodeTable').DataTable( {
        // "lengthMenu": [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
        'language': {
            "emptyTable":     "Không có dữ liệu",
            "info":           "Hiển thị từ _START_ đến _END_ của _TOTAL_ mã",
            "infoEmpty":      "Đang hiển thị từ 0 đến 0 của 0 mã",
            "infoFiltered":   "(kết quả lọc từ tất cả _MAX_ mã)",
            "infoPostFix":    "",
            "thousands":      ",",
            "lengthMenu":     "Hiển thị _MENU_ mã",
            "loadingRecords": "Đang tải...",
            "processing":     "Đang thực hiện...",
            "search":         "Tìm mã:",
            "zeroRecords":    "Không có mã nào phù hợp",
            "paginate": {
                "first":      "Trang đầu",
                "last":       "Trang cuối",
                "next":       "Tiếp theo",
                "previous":   "Trước đó"
            },
        },
        'order': []
    });
});
</script>
{% endif %}

{% include 'Promotion/form.js.tpl' %}
{% if not promotion.getId %}
    {% include 'Promotion/form.js.new.tpl' %}
{% else %}
    {% include 'Promotion/form.js.edit.tpl' %}
{% endif %}

{% endblock %}
