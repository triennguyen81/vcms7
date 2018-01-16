<label for="html">{% lang email_content = "Nội dung" %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
<div class="row">
    <div class="col-md-12 btn-group">
        <input id="use-html" type="hidden" name="use_html" value="1" />
        <button title="{% lang email_send_use_html = "Sử dụng mã HTML" %}" data-ishtml="true" type="button" id="btn-html" class="btn btn-info">HTML</button>
        <button data-toggle="modal" data-target="#preview" type="button" id="btn-preview" class="btn btn-default">{% lang email_send_preview = "Xem thử" %}</button>
    </div>
</div>
<textarea name="content" id="html" rows="15" class="form-control email-editor"></textarea>
<p class="help-block">{% lang email_send_content_help = "Dán mã HTML vào nội dung nếu bạn muốn gửi với định dạng mã này" %}.</p>
{% include 'Email/send.preview.tpl' %}