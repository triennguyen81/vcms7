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
    <div class="box box-info">
        <div class="box-header with-border">
            <i class="fa fa-plus-circle text-light-blue"></i>
            <h3 class="box-title">{% lang content_request_submit = "Gửi bài viết" %}</h3>
        </div>
        <div class="box-body">
            <div class="col-md-6">
                <label>{% lang content_request_content = "Nội dung bài viết" %}</label>
                <textarea name="content_requests_content" class='vcms-rte'></textarea>
            </div>
            <div class="col-md-6">
                <div class="row">
                    <div class="form-group">
                        <label>{% lang content_title = "Tiêu đề" %}</label>
                        <p class="help-block">{% lang content_request_submit_title_help = "Tiêu đề gợi ý. Bạn có thể thêm nhiều tiêu đề gợi ý" %}</p>
                        <div class="col-md-12">
                            <div id="title-container" class="row">
                                <div class="col-md-10">
                                    <div class="row">
                                        <input type="text" class="request-title form-control" name="content_requests_title[]" />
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
