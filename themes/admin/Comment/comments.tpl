<style type="text/css">
#comment-container {
    padding: 0 15px;
}
.comment-row {
    padding: 10px 30px;
    margin-bottom: 15px;
    border: 1px solid #ddd;
}
.comment-title {
    padding: 0px;
}
.comment-desc {
    color: #737373;
    font-style: italic;
    border-bottom: 1px dashed #ddd;
}
</style>
<div class="row">
    <div style="z-index: 1" class="col-md-12" id="comment-container">
        {% include 'Comment/response.tpl' %}
    </div>
</div>
<div class="box box-info">
    <form id="frm-comment" action="{{ BASE_URL }}{{ BASE_ADMIN }}?vs=comment/send" method="post">
    <input type="hidden" name="comments_item_id" value="{{ itemId }}" />
    <input type="hidden" name="comments_object_type" value="{{ objectType }}" />
    <div class="box-header width-border">
        <i class="fa fa-wechat text-light-blue"></i>
        <h3 class="box-title">{% lang comment_send = "Gửi bình luận" %}</h3>
    </div>
    <div class="box-body no-padding">
        <div class="form-group">
            <label>{% lang comment_title = "Tiêu đề" %}</label>
            <input name="comments_title" type="text" class="form-control" />
        </div>
        <div class="form-group">
            <label>{% lang comment_content = "Nội dung" %}</label>
            <textarea rows=5 class="form-control" name="comments_content"></textarea>
        </div>
    </div>
    <div class="box-footer">
        <div class="pull-right">
            <button type="submit" class="btn btn-primary">{% lang comment_submit_btn = "Gửi" %}</button>
        </div>
    </div>
    </form>
</div>
<script type="text/javascript">
$("#frm-comment").submit(function() {
    event.preventDefault();
    var $form = $( this ),
    url = $form.attr( "action" );
    $.post( url, { data: $form.serializeArray() })
    .done(function(data) {
        $("#comment-container").append(data);
    })
    .fail(function(jqXHR,textStatus) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});
</script>
