{% extends 'layout.tpl' %}
{% block header %}{% lang user_group_index_header = 'Quản lý câu hỏi' %} {% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header with-border">
            {% if not item.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">{% if not item.getId %}{% lang question_add = 'Thêm câu hỏi' %}
                {% else %}{% lang question_edit = 'Chỉnh sửa câu hỏi' %}{% endif %}
            </h3>
        </div>
        <form action="{{ MODULE_URL }}save/{{ item.getId }}" method="post">
            <div class="box-body">
                <div class="form-group">
                    <label>{% lang question_title = 'Tiêu đề câu hỏi' %}  <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="form-control" name="title" value="{{ item.getTitle }}" required />
                </div>
                <div class="form-group">
                    <label>{% lang question_desc = 'Mô tả' %}</label>
                    <textarea name="description" class="form-control" row="5">{{ item.getDescription }}</textarea>
                </div>
                <div class="form-group w-25">
                    <label>{% lang adminmenu_order = 'Thứ tự' %}</label>
                    <input type="text" class="form-control " name="order" value="{{ item.getOrder }}" />
                    <p class="help-block">{% lang question_order_help = 'Nhập vào số thứ tự để sắp xếp. Thứ tự càng cao sẽ được ưu tiên sắp xếp trước.' %}</p>
                </div>
                <div class="form-group">
                    <label>{% lang global_status = 'Trạng thái' %}</label>
                        <div class="checkbox">
                        <input value="1" class="minimal" type="checkbox" name="status"{% if item.getStatus or item.getStatus is null %} checked{% endif %} /> {% lang global_active = 'Kích hoạt' %}
                    </div>
                </div>
            </div>
            <div class="box-footer">
                <button type="submit" name="submit" class="btn btn-primary pull-right">
                    {% if not item.getId %}{% lang global_add_btn = 'Thêm' %}
                    {% else %}{% lang global_edit_btn = 'Sửa' %}{% endif %}
                </button>
                {% if not item.getId %}<button type="reset" class="btn btn-default pull-right">{% lang global_cancel_btn = 'Bỏ qua' %}</button>
                {% else %}<button type="submit" name="cancel" value="1" class="btn btn-default pull-right">{% lang global_cancel_btn = 'Bỏ qua' %}</button>{% endif %}
            </div>
        </form>
    </div>
</div>
{% endblock %}
{% block custom_js %}
{% endblock %}
