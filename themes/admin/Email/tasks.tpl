{% extends 'layout.tpl' %}

{% block header %}
    {% lang email_tasks_header_title = 'Quản lý tác vụ gửi email' %}
{% endblock %}

{% block custom_css %}{% endblock custom_css %}

{% block body %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header">
            <form action="{{ MODULE_URL }}searchTasks" method="post">
                <div class="col-md-2">
                    <input name="keyword" type="text" class="form-control" placeholder="{% lang noedit email_search_title_placeholder = 'Nhập vào từ khóa tìm kiếm' %}" value="{{ REQUEST.get('keyword') }}" />
                </div>
                <div class="col-md-10">
                    <button type="submit" class="btn btn-primary btn-search">{% lang email_search_button = 'Tìm kiếm' %}</button>
                </div>
            </form>
        </div>
    </div>
</div>

{% if task.getId %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header">
            <i class="fa fa-tasks text-light-blue"></i>
            <h3 class="box-title">{% lang email_task_progressing = 'Tác vụ đang xử lý' %}: <strong>{{ task.getTitle }}</strong></h3>

            <div class="pull-right">
                <a title="{% lang email_task_pause_title = 'Tạm ngừng tác vụ này' %}" href="{{ MODULE_URL }}pauseTask/{{ task.getId }}" class="btn btn-warning"><i class="fa fa-pause-circle">&nbsp;</i>{% lang email_task_pause_title = 'Tạm ngừng tác vụ này' %}</a>
            </div>
        </div>
        <div class="box-body">
            <div class="progress">
                <div class="progress-bar progress-bar-striped active" role="progressbar"
                aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width:40%">40%</div>
            </div>
        </div>
    </div>
</div>
{% endif %}

<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang email_tasks_list = 'Danh sách tác vụ gửi email' %}</h3>

            <div class="pull-right">
                <a href="{{ MODULE_URL }}createTask" class="btn btn-primary" title="{% lang email_task_create_btn = "Tạo tác vụ" %}"><i class="fa fa-send"></i> {% lang email_task_create_btn = "Tạo tác vụ" %}</a>
            </div>
        </div>
        <div class="box-body table-responsive no-padding">
            <table id="list-emails-subscribed" class="table table-responsive table-hover table-striped">
                <tr>
                    <th>{% lang email_task_title = 'Tiêu đề email' %}</th>
                    <th>{% lang email_task_name_from = 'Tên người gửi' %}</th>
                    <th>{% lang email_task_created_date = 'Ngày tạo' %}</th>
                    <th>{% lang email_task_total_success = 'Số email gửi thành công' %}</th>
                    <th>{% lang email_task_total_fail = 'Số email gửi thất bại' %}</th>
                    <th>{% lang global_status = 'Trạng thái' %}</th>
                    <th style="width: 120px">{% lang email_task_control = 'Điều khiển' %}</th>
                    <th style="width: 50px">{% lang global_edit = 'Sửa' %}</th>
                    <th style="width: 50px">{% lang global_delete = 'Xóa' %}</th>
                </tr>
                {% set listStatus = constant("VSEmailTaskStatus::STATUS"
                ) %}
                {% set listIcons = constant("VSEmailTaskStatus::ICONS") %}
                {% set listLabels = constant("VSEmailTaskStatus::LABELS") %}
                {% for row in list %}
                    <tr>
                        <td>{{ row.getTitle }}</td>
                        <td>{{ row.getNameFrom }}</td>
                        <td>{{ row.getCreatedAt|date('d/m/Y - H:i:s') }}</td>
                        <td>{{ row.getTotalSuccess }}</td>
                        <td>{{ row.getTotalFail }}</td>
                        <td>
                            <span class="label label-{{ listLabels[row.getStatus] }}"><i class="{{ listIcons[row.getStatus] }}"></i> {{ LANG.t('email_task_status_' ~ row.getStatus, listStatus[row.getStatus]) }}</span>
                        </td>
                        <td>
                        {% if row.getStatus == constant("VSEmailTaskStatus::WAITING") or row.getStatus == constant("VSEmailTaskStatus::PAUSING") %}
                            <a title="{% lang email_task_start_title = 'Kích hoạt tác vụ này' %}" href="{{ MODULE_URL }}startTask/{{ row.getId }}"><i class="fa-2x fa fa-play-circle">&nbsp;</i></a>
                        {% endif %}
                        {% if row.getStatus == constant("VSEmailTaskStatus::PROGRESSING") or row.getStatus == constant("VSEmailTaskStatus::SENDING") or row.getStatus == constant("VSEmailTaskStatus::RESENDING") %}
                            <a title="{% lang email_task_pause_title = 'Tạm ngừng tác vụ này' %}" href="{{ MODULE_URL }}pauseTask/{{ row.getId }}"><i class="fa-2x fa fa-pause-circle">&nbsp;</i></a>
                        {% endif %}
                        {% if row.getStatus == constant("VSEmailTaskStatus::DONE") and row.getTotalFail > 0 %}
                            <a title="{% lang email_task_resend_title = 'Gửi lại các email bị lỗi' %}" href="{{ MODULE_URL }}resendTask/{{ row.getId }}"><i class="fa-2x fa fa-reply">&nbsp;</i></a>
                        {% endif %}
                        </td>
                        <td>
                            <a title="{% lang noedit email_task_btn_edit_hint = "Sửa nội dung tác vụ này" %}" href="{{ MODULE_URL }}editTask/{{ row.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}{{ paramsReturn is defined ? '&' ~ paramsReturn }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a>
                        </td>
                        <td>
                            <a title="{% lang noedit email_task_btn_delete_hint = "Xoá tác vụ này" %}" data-url="{{ MODULE_URL }}deleteTask/{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a>
                        </td>
                    </tr>
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            {% include 'partials/paging.tpl' %}
        </div><!-- .box-footer -->
    </div><!-- .box -->
</div>

{% endblock %}

{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% endblock custom_js %}
