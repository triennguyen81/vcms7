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
            <div class="form-group">
                <div class="pull-left" style="width: 160px">
                    <label>{% lang email_task_total_success = 'Số email gửi thành công' %}</label>
                </div>
                <div class="pull-left">
                    <span class="label label-success">{{ task.getTotalSuccess }}</span>
                </div>
                <div class="clearfix"></div>
                <div class="pull-left" style="width: 160px">
                    <label>{% lang email_task_total_fail = 'Số email gửi thất bại' %}</label>
                </div>
                <div class="pull-left">
                    <span class="label label-danger">{{ task.getTotalFail }}</span>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="clearfix"></div>
            <div class="progress">
                <div class="progress-bar progress-bar-striped active" role="progressbar"
                aria-valuenow="{{ task.getProgressPercent }}" aria-valuemin="0" aria-valuemax="100" style="min-width: 20px;width:{{ task.getProgressPercent }}%">{{ task.getProgressPercent }}%</div>
            </div>
        </div>
    </div>
</div>