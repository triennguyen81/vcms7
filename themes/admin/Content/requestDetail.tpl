<div class="box box-info">
    <div class="box-header width-border">
        <i class="fa fa-info-circle text-light-blue"></i>
        <h3 class="box-title">{% lang content_request_info = "Thông tin yêu cầu bài viết" %}</h3>
    </div>
    <div class="box-body no-padding">
        <div class="col-md-3">- {% lang content_request_detail_type = "Bài viết" %}</div>
        <div class="col-md-9">: {{ data.getGrade.getTitle }}</div>
        <div class="col-md-3">- {% lang content_request_title = "Tiêu đề" %}</div>
        <div class="col-md-9">: {% if data.getTitle %}{{ data.getTitle }}{% else %}{% lang content_request_norequire = "Không yêu cầu" %}{% endif %}</div>
        <div class="col-md-3">- {% lang content_request_user = "Người yêu cầu" %}</div>
        <div class="col-md-9">: {{ data.getUser.getFirstName }}</div>
        <div class="col-md-3">- {% lang content_request_project = "Dự án" %}</div>
        <div class="col-md-9">: {{ data.getProject.getName }}</div>
        <div class="col-md-3">- {% lang content_request_assign = "Người viết" %}</div>
        <div class="col-md-9">: {% if row.isAssigned %}{{ row.getAssign.getFirstName }}
            {% else %}{% lang content_not_assigned = "Chưa phân công" %}{% endif %}</div>
        <div class="col-md-3">- {% lang content_request_detail_time = "Thời gian gửi" %}</div>
        <div class="col-md-9">: {{ data.getTime }}</div>
        <div class="col-md-3">- {% lang content_request_status = "Tình trạng" %}</div>
        <div class="col-md-9">: {% if row.getContentId %}{% lang content_written = "Đã viết" %}
            {% else %}{% lang content_not_write = "Chưa viết" %}{% endif %}</div>
        <div class="col-md-12">- {% lang content_request_more = "Thông tin khác" %}</div>
    </div><!-- .box-body -->
</div><!-- .box-info -->
{% comment ContentRequest = data.getId %}
