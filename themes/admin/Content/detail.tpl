<div class="box box-info">
    <div class="box-header width-border">
        <i class="fa fa-info-circle text-light-blue"></i>
        <h3 class="box-title">{% lang content_info = "Thông tin bài viết" %}</h3>
    </div>
    <div class="box-body no-padding">
        <div class="col-md-8">
            <div class="row">
                <div class="col-md-4">- {% lang content_type = "Bài viết" %}</div>
                <div class="col-md-8">: {{ content.getGrade.getTitle }}</div>
                <div class="col-md-4">- {% lang content_detail_title = "Tiêu đề" %}</div>
                <div class="col-md-8">: {{ content.getTitle }}</div>
                <div class="col-md-4">- {% lang content_project = "Dự án" %}</div>
                <div class="col-md-8">: {{ content.getProject.getName }}</div>
                <div class="col-md-4">- {% lang content_writer = "Người viết" %}</div>
                <div class="col-md-8">: {{ content.getUser.getFirstName }} {{ content.getUser.getLastName }}</div>
                <div class="col-md-4">- {% lang content_time = "Thời gian gửi" %}</div>
                <div class="col-md-8">: {{ content.getTime }}</div>
                <div class="col-md-4">- {% lang content_intro = "Mô tả" %}</div>
                <div class="col-md-8">: {{ content.getIntro }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="pull-right">
                <a href="{{ MODULE_URL }}download&contentId={{ content.getId }}" title="{% lang content_download = "Tải toàn bộ nội dung" %}" class="btn btn-info"><i class="fa fa-download"></i></a>
                <a onclick="copyToClipboard('p1')"  title="{% lang content_copy = "Copy nội dung bài viết" %}" class="btn btn-info"><i class="fa fa-copy"></i></a>
            </div>
        </div>
        <div class="col-md-12">- {% lang content_content = "Nội dung" %}</div>
        <div class="col-md-12" id="content">{{ content.getContent | raw }}</div>
        <p id="p1">Test copy</p>
    </div><!-- .box-body -->
</div><!-- .box-info -->
{% comment Content = content.getId %}
<script type="text/javascript">
function copyToClipboard(elementId) {

  // Create a "hidden" input
  var aux = document.createElement("input");

  // Assign it the value of the specified element
  aux.setAttribute("value", document.getElementById(elementId).innerHTML);

  // Append it to the body
  document.body.appendChild(aux);

  // Highlight its content
  aux.select();

  // Copy the highlighted text
  document.execCommand("copy");

  // Remove it from the body
  document.body.removeChild(aux);

}
</script>
