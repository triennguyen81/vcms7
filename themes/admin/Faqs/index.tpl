{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t(REQUEST.vs(0) ~ '_index_header',"Quản lý FAQs") }} {% endblock %}
{% block body %}
<div class="col-md-12">
    <form id="form_multi_update_faqs" action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box box-info">
        <div class="box-header with-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{{ LANG.t(REQUEST.vs(0) ~ '_title_header',"Danh sách câu hỏi") }}</h3>
            <div class="pull-right">
                
                {% hasperm REQUEST.vs(0)~'/add' %}
                    <hasperm>
                        <a href="{{ MODULE_URL }}add" class="btn btn-info">
                            <i class="fa fa-plus"></i> {% lang article_btn_create = 'Thêm mới' %}
                        </a>
                    </hasperm>
                {% endperm %}
            </div>
        </div><!-- .box-header -->
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th style="width: 20px">
                        <input id="chkAllFAQs" name="chkAll" class="minimal" type="checkbox">
                    </th>
                    <th>{% lang faqs_name = 'Tên' %}</th>
                    <th>{% lang global_description = 'Mô tả' %}</th>
                    <th style="width: 80px">{% lang global_status = 'Trạng thái' %}</th>
                    <th style="width: 40px">{% lang global_edit = 'Sửa' %}</th>
                    <th style="width: 40px">{% lang global_delete = 'Xoá' %}</th>
                </tr>
                {% for item in items %}
                    <tr>
                        <td>
                            <input name="chkId[]" class="minimal chkFAQs" type="checkbox" value="{{ item.getId }}">
                        </td>
                        <td>{{ item.getName }}</td>
                        <td>{{ item.getDescription }}</td>
                        <td>
                        <a class="vs-status" data-id="{{ item.getId }}" data-status={{ item.getStatus?'true':'false' }} href="#" title="{% if item.getStatus %}{% lang global_btn_status_enable = 'Trạng thái đang được bật, bấm vào đây để TẮT' %}{% else %}{% lang global_btn_status_disable = 'Trạng thái đang được tắt, bấm vào đây để BẬT' %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ item.getStatus?'on':'off' }}"></i></a>
                    </td>
                    <td>
                        <a class="btn btn-info" title="{% lang noedit article_btn_edit_hint = 'Sửa nội dung bài này' %}" href="{{ MODULE_URL }}edit/{{ item.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}{{ paramsReturn is defined ? '&' ~ paramsReturn }}"><i class="fa fa-edit"></i></a>
                    </td>
                    <td>
                        <a class="btn btn-danger" title="{% lang noedit article_btn_delete_hint = 'Xoá bài này' %}" data-name="{{ item.getName }}" data-url="{{ MODULE_URL }}delete/{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="fa fa-close"></i></a>
                    </td>
                    </tr>
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}">
                <i class="fa fa-remove"></i> {% lang global_delete = 'Xóa' %}
            </button>
            {% include 'partials/paging.tpl' %}
        </div><!-- .box-footer -->
    </div><!-- .box -->
    </form>
</div>
{% endblock %}
{% block custom_js %}

{% include 'partials/modal.confirm.tpl' %}
<script>
$vsAdmin.initCheckAll('#form_multi_update_faqs', '#chkAllFAQs', '.chkFAQs');
</script>
{% if view %}
<script>
$('#frm-project').modal('show');
</script>
{% endif %}
<script>
    $( "#edit_info" ).click(function() {
       $('#frm-booking').modal('show');
    });
</script>
{% endblock custom_js %}
