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
    <label for="to-name">{% lang email_send_to_name = "Tên người nhận" %}</label>
    <input id="to-name" name="to_name" type="text" class="form-control" />
    <p class="help-block">{% lang email_send_to_name_help = "Để trống nếu không hiển thị tên" %}.</p>
</div>
<div class="form-group">
    <label for="to">{% lang email_send_to = "Địa chỉ người nhận" %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
    <input id="to" name="to" type="email" class="form-control" />
</div>
<div class="form-group">
    <label for="title">{% lang email_send_title = "Tiêu đề email" %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
    <input id="title" name="title" type="text" class="form-control" />
</div>