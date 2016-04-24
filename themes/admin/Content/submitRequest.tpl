{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">
.request-title {
    margin-bottom: 10px;
}
</style>
{% endblock %}
{% block header %}
    {% lang content_request_submit = "Gửi bài viết" %}
{% endblock %}
{% block body %}
<div class="col-md-12">
    <form action="{{ MODULE_URL }}submit" method="post">
    {% if request %}
        <input type="hidden" name="content_requests_id" value="{{ request.getId }}" />
        <input type="hidden" name="contents_projects_id" value="{{ request.getProject.getId }}" />
        <input type="hidden" name="contents_grade_id" value="{{ request.getGrade.getId }}" />
    {% endif %}
    <div class="box box-info">
        <div class="box-header with-border">
            <i class="fa fa-plus-circle text-light-blue"></i>
            <h3 class="box-title">{% lang content_request_submit = "Gửi bài viết" %}</h3>
        </div>
        <div class="box-body">
            <div class="col-md-6">
                <label>{% lang content_request_content = "Nội dung bài viết" %}</label>
                <p class="help-block">{% lang content_help = "Trong trường hợp không đính kèm file, bạn phải nhập vào nội dung dưới đây" %}</p>
                <textarea name="contents_content" class='vcms-rte'>{{ content.getContent }}</textarea>
            </div>
            <div class="col-md-6">
                <div class="row">
                    {% if request %}
                    <div class="callout callout-info">
                            <h4>Thông tin yêu cầu</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <p>Mã yêu cầu: {{ request.getId }}</p>
                                <p>Dự án: {{ request.getProject.getName }}</p>
                                <p>Loại bài: {{ request.getGrade.getTitle }}</p>
                            </div>
                            <div class="col-md-6">
                                <p>Tiêu đề: {{ request.getTitle }}</p>
                                <p>Người yêu cầu: {{ request.getUser.getFirtName }}</p>
                                <p>Thời gian: {{ request.getTime }}</p>
                            </div>
                        </div>
                    </div>
                    {% endif %}
                    <div class="form-group">
                        <label>{% lang content_title = "Tiêu đề" %}</label>
                        <p class="help-block">{% lang content_request_submit_title_help = "Tiêu đề gợi ý. Bạn có thể thêm nhiều tiêu đề gợi ý" %}</p>
                        <div class="col-md-12">
                            <div id="title-container" class="row">
                                <div class="col-md-10">
                                    <div class="row">
                                        <input value="{{ content.getTitle }}" type="text" class="request-title form-control" name="content_requests_title[]" />
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="row">
                                        &nbsp;<a class="more-title btn btn-default"><i class="fa fa-plus"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>{% lang content_intro = "Mô tả bài viết" %}</label>
                        <textarea rows="3" class="form-control" name="contents_intro">{{ content.getIntro }}</textarea>
                    </div>
                    <div class="form-group">
                        <label>{% lang content_request_file = "File & hình ảnh đính kèm" %}</label>
                        {% include 'File/data.tpl' %}
                    </div>
                    <div class="form-group">
                        <button type="submit" name="submit" class="btn btn-primary">
                            {% lang content_request_submit_btn = "Gửi bài" %}
                        </button>
                        <div class="pull-right">
                            <a onclick="location.href='{{ MODULE_URL }}requestlist'" class="btn btn-default">{% lang global_cancel_button = "Bỏ qua" %}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- .box-body -->
    </div>
    </form>
    <div id="request-detail">
    </div>
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/rte.tpl' %}
{% include 'partials/filer.tpl' %}
<script type="text/javascript">
var count = 1;
$('#title-container').on('click','.more-title', function() {
    var html = '<div class="col-md-10"><div class="row"><input type="text" class="request-title form-control" name="content_requests_title[]" /></div></div><div class="col-md-2"><div class="row">&nbsp;<a id="" class="more-title btn btn-default"><i class="fa fa-plus"></i></a></div></div>';
    $('#title-container').append(html);
    $(this).remove();
    count++;
    if(count > 2) { $('.more-title').remove(); }
});
</script>
{% endblock %}
