{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">
#grid-detail {
    width: 100%;
    overflow-x: scroll;
}
.comment-td {
    position: relative;
}
.comment-wrapper {
    display: none;
    position: absolute;
    bottom: 10px;
    right: 10px;
    background: #fff;
    border: 1px solid #ddd;
    padding: 10px 15px;
    width: 500px;
    box-shadow: 5px 5px 5px #888;
}
</style>
{% endblock %}
{% block header %}
    {% lang content_request_header = "Gửi yêu cầu viết bài" %}
{% endblock %}
{% block body %}
<div class="col-md-12">
    <form id="frm-content-request" action="{{ MODULE_URL }}request" method="post">
    <div class="box box-info">
        <div class="box-header with-border">
            <i class="fa fa-plus-circle text-light-blue"></i>
            <h3 class="box-title">{% lang content_request = "Yêu cầu bài viết" %}</h3>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>{% lang content_choose_project = "Chọn dự án" %}</label>
                        <select id="content-requests-project" class="form-control select2" name="content_requests_project">
                            {% for project in projects %}
                            <option value="{{ project.getId }}">{{ project.getName }}</option>
                            {% endfor %}
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <div class="pull-right">
                            <label>{% lang content_select_all = "Chọn tất cả" %}</label>
                            <input id="select-all-keywords" type="checkbox" class="minimal form-control" />
                        </div>
                        <label>{% lang content_choose_keywords = "Chọn từ khoá" %}</label>
                        <select name="content_requests_keywords" class="form-control select2" multiple id="choose-keywords">
                            {% include 'Content/keywords.tpl' %}
                        </select>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>{% lang content_content_type = "Loại bài viết" %}</label>
                <p class="help-block">{% lang content_type_help = "Nhập vào số lượng bài viết yêu cầu tương ứng với từng loại bài viết" %}</p>
            </div>
            <div class="row">
                {% for type in contentTypes %}
                <div class="col-md-2">
                        <div class="form-group">
                            <label>{{ type.getTitle }}</label>
                            <input value="" name="content_requests_type_{{ type.getId }}" type="text" class="form-control" />
                        </div>
                </div>
                {% endfor %}
            </div>
        </div><!-- .box-body -->
        <div class="box-footer">
            <button type="submit" name="submit" class="btn btn-primary">
                {% lang content_continue_btn = "Tiếp tục" %}
            </button>
            <div class="pull-right">
                <a onclick="location.href='{{ MODULE_URL }}website'" class="btn btn-default">{% lang global_cancel_button = "Bỏ qua" %}</a>
            </div>
        </div><!-- .box-footer -->
    </div>
    </form>
    <div id="request-detail">
    </div>
</div>
{% endblock %}
{% block custom_js %}
<script type="text/javascript">
$('#select-all-keywords').on('ifChecked', function(){
    $("#choose-keywords > option").prop("selected","selected");
    $('#choose-keywords').trigger('change');
});
$('#select-all-keywords').on('ifUnchecked', function(){
    $("#choose-keywords > option").removeAttr("selected");
    $('#choose-keywords').trigger('change');
});

// Build detail request form
$('#frm-content-request').submit(function() {
    // Stop form from submitting normally
    event.preventDefault();
    // Get some values from elements on the page:
    var $form = $( this ),
    url = $form.attr( "action" );
    // Get selected keywords' value
    var keywords = $('#choose-keywords').select2('val');
    $.post( url, { data: $form.serializeArray(), keywords: keywords })
    .done(function(data) {
        $('#request-detail').html(data);
    })
    .fail(function(jqXHR,textStatus) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});
// Get list of keywords from chosen projects
$('#content-requests-project').change(function() {
    blockPage();

    var project_id = $(this).val();
    var url = '{{ MODULE_URL }}getkeywords';

    $.get(url,{ project_id: project_id })
    .done(function(data) {
        $("#choose-keywords").html(data);
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });

    unBlockPage();
});
</script>
{% endblock %}
