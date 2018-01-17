<div class="form-group">
    <label for="from-name">{% lang email_send_from_name = "Tên người gửi" %}</label>
    <input placeholder="{{ SETTING.s('global_public_email_from_name','Admin') }}" id="from-name" name="from_name" type="text" class="form-control" />
    <p class="help-block">{% lang email_send_from_name_help = "Để trống nếu sử dụng tên mặc định" %}.</p>
</div>
<div class="form-group">
    <label for="from">{% lang email_send_from = "Địa chỉ người gửi" %}</label>
    <input placeholder="{{ SETTING.s('global_public_email_from_address','cms@vietsol.net') }}" id="from" name="from" type="email" class="form-control" />
    <p class="help-block">{% lang email_send_from_help = "Để trống nếu sử dụng email mặc định" %}.</p>
</div>
<div class="form-group">
    <label>{% lang email_list_selected = 'Danh sách email nhận' %}</label>
    <div id="list-selected">{% include 'Email/list.selected.tpl' %}</div>
    <p class="help-block">{% lang email_list_selected_help = 'Nếu không có email nào được chọn thì hệ thống sẽ gửi cho tất cả các email đã đăng ký mà không bị vô hiệu hóa' %}</p>
</div>
<div class="form-group">
    <label for="title">{% lang email_send_title = "Tiêu đề email" %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
    <input id="title" name="title" type="text" class="form-control" />
</div>
{% if newsletterInstalled %}
<div class="form-group">
    <label for="select-content">{% lang email_select_content = 'Chọn nội dung gửi' %}</label>
    <select id="select-content" name="content_selected" class="form-control">
        <option value="newsletter">{% lang email_content_newsletter = "Nội dung bản tin" %}</option>
        <option value="html">{% lang email_content_html = "Nội dung tùy biến" %}</option>
    </select>
</div>
{% endif %}