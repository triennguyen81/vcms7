{% extends 'layout.tpl' %}
{% block custom_css %}
{% include 'Category/category.item.css.tpl' %}
{% endblock custom_css %}
{% block header %}{% lang accounting_category_header = 'Hạng mục thu/chi' %}{% endblock %}
{% block body %}
<div class="col-lg-5 col-md-6">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang accounting_category_delete_title = 'Xoá hạng mục thu chi' %}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <form id="frm-category-delete" action="{{ MODULE_URL }}deletecategory" method="post">
            <input type="hidden" name="category_id" value="{{ category.getId }}" />
            <p class="help-block">{% lang accounting_category_delete_help = 'Bạn đang yêu cầu xoá hạng mục <b>#%d %s</b>.
            Vui lòng chọn hạng mục để <b>chuyển toàn bộ giao dịch</b> trong hạng mục mà bạn muốn xoá.</p>' category.getId category.getTitle %}
            <div class="input-group" style="max-width: 390px">
                <select name="destination" class="form-control vs-select" style="max-width: 300px">
                    <option value="">{% lang accounting_category_delete_select = 'Chọn hạng mục' %}</option>
                    {% for row in categories %}
                    {% if row.getId != category.getId %}<option value="{{ row.getId }}">{{ row.getTitle }}</option>{% endif %}
                    {% endfor %}
                </select>
                <div class="input-group-btn">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> {% lang global_confirm = 'Xác nhận' %}</button>
                </div>
            </div>
            </form>
        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
</div>
<div class="col-md-6">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang accounting_category_list = 'Danh sách hạng mục' %}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body no-padding">
            {% include 'Accounting/Category/categories.tpl' %}
        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
</div>
{% endblock %}
{% block custom_js %}
<script type="text/javascript">
$("#frm-category-delete").validate({
    rules: {
        destination: {
            required: true
        }
    },
    messages: {
        destination: {
            required: '{% lang accounting_category_delete_no_destination = 'Bạn chưa chọn hạng mục để chuyển giao dịch' %}'
        }
    },
    errorPlacement: function(error, element) {
        error.insertAfter('.input-group');
    }
});
</script>
{% endblock custom_js %}
