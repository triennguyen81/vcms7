{% extends 'layout.tpl' %}

{% block header %}
    {% lang email_tasks_header_title = 'Quản lý tác vụ gửi email' %}
{% endblock %}

{% block custom_css %}
<style type="text/css">
#list-selected .label {
    padding: 5px
}
#list-selected .close {
    float: none;
    margin-left: 5px;
    position: relative;
    top: 3px
}
</style>
{% endblock %}

{% block body %}
<div class="col-md-12">
    <form id="frm-send" action="{{ MODULE_URL }}saveTask/{{ task.getId }}" method="post">
    <div class="box box-info">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">
            {% if not task.getId %}
                {% lang email_task_create_form_title = 'Tạo tác vụ gửi email mới' %}
            {% else %}
                {% lang email_task_edit_form_title = 'Sửa tác vụ gửi email' %}: {{ task.getTitle }}
            {% endif %}
            </h3>

            <div class="pull-right">
            {% if task.getId %}
                <a href="{{ MODULE_URL }}viewTaskContent/{{ task.getId }}" class="btn btn-info" target="_blank">{% lang email_task_view_content_button = 'Xem nội dung' %}</a>
            {% endif %}
            </div>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-12" id="send-result"></div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="from-name">{% lang email_send_from_name = "Tên người gửi" %}</label>
                        <input placeholder="{{ SETTING.s('email_public_from_name','Admin') }}" id="from-name" name="name_from" type="text" class="form-control" value="{{ task.getNameFrom }}" />
                        <p class="help-block">{% lang email_send_from_name_help = "Để trống nếu sử dụng tên mặc định" %}.</p>
                    </div>
                    <div class="form-group">
                        <label>{% lang email_task_select_groups = 'Chọn nhóm email nhận' %}</label>
                        <select name="email_groups[]" class="select-email-groups form-control" multiple="multiple">
                        {% for g in groups %}
                            <option value="{{ g.getId }}"{{ g.getId in task.getGroups|keys ? ' selected' }}>{{ g.getTitle }}</option>
                        {% endfor %}
                        </select>
                        <p class="help-block">{% lang email_task_select_groups_help = 'Nếu không có nhóm nào được chọn thì hệ thống sẽ gửi cho tất cả các email đã đăng ký mà không bị vô hiệu hóa' %}</p>
                    </div>
                    <div class="form-group">
                        <label for="title">{% lang email_send_title = "Tiêu đề email" %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                        <input id="title" name="title" type="text" class="form-control" value="{{ task.getTitle }}" />
                    </div>
                    {% if newsletterInstalled %}
                    <div class="form-group">
                        <label for="select-content">{% lang email_select_content = 'Chọn nội dung gửi' %}</label>
                        <select id="select-content" name="content_selected" class="form-control">
                            <option value="newsletter" data-tab="#tab-email-content-newsletter">{% lang email_content_newsletter = "Nội dung bản tin" %}</option>
                            <option value="html" data-tab="#tab-email-content">{% lang email_content_html = "Nội dung tùy biến" %}</option>
                        </select>
                    </div>
                    {% endif %}
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">{% lang email_task_save_button = 'Lưu' %}</button>
                        {% if task.getId %}
                            <a href="{{ MODULE_URL }}tasks" class="btn btn-default" title="">{% lang email_task_form_cancel = 'Hủy bỏ' %}</a>
                        {% endif %}
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="nav-tabs-custom">
                        <ul class="nav nav-tabs">
                        {% if newsletterInstalled %}
                            <li class="active">
                                <a id="tab-email-content-newsletter" href="#email-content-newsletter" data-toggle="tab">{% lang email_content_newsletter = "Nội dung bản tin" %}</a>
                            </li>
                        {% endif %}
                            <li>
                                <a id="tab-email-content" href="#email-content" data-toggle="tab">{% lang email_content_html = "Nội dung tùy biến" %}</a>
                            </li>
                        </ul>
                        <div class="tab-content">
                        {% if newsletterInstalled %}
                            <div id="email-content-newsletter" class="tab-pane active">
                                {{ contentNewsletter|raw }}
                            </div>
                        {% endif %}
                            <div id="email-content" class="tab-pane">
                                {% include 'Email/send.tab.html.tpl' %}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- .box-body -->
        <div class="box-footer">
            <div class="pull-right">
            {% if task.getId %}
                <a href="{{ MODULE_URL }}viewTaskContent/{{ task.getId }}" class="btn btn-info" target="_blank">{% lang email_task_view_content_button = 'Xem nội dung' %}</a>
            {% endif %}
            </div>
        </div><!-- .box-footer -->
    </div><!-- .box -->
    </form>
</div>
{% endblock %}

{% block custom_js %}
{% include 'partials/rte.tpl' %}
<script type="text/javascript">
$(document).on('click', '#list-selected .close', function() {
    $vsAdmin.post('{{ MODULE_URL }}unselect', {
        data: {
            id: $(this).data('id')
        },
        success: function($response) {
            $('#list-selected').html($response.data);
        },
        fail: function($response) {
            $vsAdmin.showError($response.message);
        }
    });
});

$(document).ready(function() {
    $('#select-content').change(function() {
        var tabActive = $(this).find(':selected').data('tab');

        $(tabActive).tab('show');
    });

    $(".select-email-groups").select2({
        tags: true,
        multiple: true
    });
});
</script>
{% endblock %}
