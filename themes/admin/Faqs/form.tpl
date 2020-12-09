{% extends 'layout.tpl' %}
{% block header %}{% lang user_group_index_header = 'Quản lý câu hỏi' %} {% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header with-border">
            {% if not item.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">{% if not item.getId %}{% lang faqs_add = 'Thêm FAQs' %}
                {% else %}{% lang faqs_edit = 'Chỉnh sửa FAQs' %}{% endif %}
            </h3>
        </div>
        <form action="{{ MODULE_URL }}save/{{ item.getId }}" method="post">
            <div class="box-body">
                
                <div class="form-group">
                    <label>{% lang faqs_name = 'Tên' %}  <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="form-control" name="name" value="{{ item.getName }}" required />
                </div>
                <div class="form-group">
                        <label>{% lang question_desc = 'Mô tả' %}</label>
                        <textarea name="description" class="form-control" row="5">{{ item.getDescription }}</textarea>
                </div>
                <div class="faqs-question">
                <table class="table table-responsive table-hover table-striped">
                    <thead>
                        <tr>
                            <th style="width: 4%;">{% lang credential_share_no = 'STT' %}</th>
                            <th style="width: 45%;">{% lang faqs_question = 'Câu hỏi' %}</th>
                            <th style="width: 45%;">{% lang faqs_answer = 'Trả hỏi' %}</th>
                            <th style="width: 3%;">&nbsp;</th>
                            <th style="width: 3%;">&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody>
                        {% set questionCount = item.getItems|length %}
                        {% for faqs in item.getItems %}
                        <tr>
                            <td class="question-no">{{ loop.index }}</td>
                            <td>
                                {{ faqs.getQuestion }}
                            </td>
                            <td>
                                {{ faqs.getAnswer }}
                            </td>
                            <td><a data-toggle="modal" data-target="#modal-ajax" href="{{ MODULE_URL }}editquestion/{{ faqs.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                            <td>
                                {# <a title="{% lang noedit article_btn_delete_hint = 'Xoá bài này' %}" data-name="{{ item.getName }}" data-url="{{ MODULE_URL }}deletequestion/{{ faqs.getId }}?urlReturn={{ MODULE_URL }}faqs/edit/{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="fa fa-2x fa-close text-red "></i></a> #}
                                <a data-id="{{ faqs.getId }}" title="{% lang noedit credential_share_btn_delete_title = 'Xoá chia sẻ này' %}" class="faqs-question-btn-delete"><i class="text-red fa-2x fa fa-close"></i></a>
                            </td>
                            
                        </tr>
                        {% endfor %}
                        <tr>
                            <td class="question-no">{{ questionCount+1 }}</td>
                            <td>
                                <div class="form-group">
                                <textarea name="faqs[question][]" class="form-control faqs-question" rows="3" ></textarea>
                                </div>
                                
                            </td>
                            <td>
                                <div class="form-group">
                                    <textarea name="faqs[answer][]" class="form-control faqs-answer" rows="3"></textarea>
                                </div>
                            </td>
                            <td><button title="{% lang noedit question_btn_add_title = 'Thêm câu hỏi' %}" type="button" class="faqs-btn-add btn btn-info"><i class="fa fa-plus"></i></button></td>
                        </tr>
                    </tbody>
                </table>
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
                    {% else %}{% lang global_save_btn = 'Lưu' %}{% endif %}
                </button>
                {% if not item.getId %}<button type="reset" class="btn btn-default pull-right">{% lang global_cancel_btn = 'Bỏ qua' %}</button>
                {% else %}<button type="button" onclick="location.href='{{ MODULE_URL }}'" name="cancel" value="1" class="btn btn-default pull-right">{% lang global_cancel_btn = 'Bỏ qua' %}</button>{% endif %}
            </div>
        </form>
    </div>
</div>
{% endblock %}
{% block custom_js %}
    {% include 'Faqs/faqs.js.tpl' %}
    {% include 'partials/editable.tpl' %}
    {% include "partials/ajax.modal.tpl" %}
    {% include "partials/modal.confirm.tpl" %}
{% endblock %}
