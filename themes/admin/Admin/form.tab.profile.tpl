<div id="admin-profile" class="tab-pane">
    <div class="row">
        <div class="col-lg-12">
            <p class="help-block">Thông tin người dùng hiển thị public. Nếu để trống, hệ thống sẽ tự động điền theo thông tin nội bộ.</p>
        </div>
        <div class="col-lg-9 col-md-7 col-sm-12 col-xs-12">
            <div class="row">
                <div class="col-lg-6 col-xs-5">
                    <div class="form-group">
                        <label for="first_name">{% lang admin_first_name = 'Tên' %}</label>
                        <input type="text" class="form-control" name="profile[first_name]" placeholder="" value="{{ admin.profile.getFirstName }}">
                        <p class="help-block">{% lang admin_firstname_help = 'Tên của bạn. Ví dụ: Tony.' %}</p>
                    </div>
                </div>
                <div class="col-lg-6 col-xs-7">
                    <div class="form-group">
                        <label for="last_name">{% lang admin_last_name = 'Họ' %}</label>
                        <input type="text" class="form-control" name="profile[last_name]" placeholder="" value="{{ admin.profile.getLastName }}">
                        <p class="help-block">{% lang admin_lastname_help = 'Họ và chữ lót. Ví dụ: Nguyễn Văn.' %}</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6 col-xs-6">
                    <div class="form-group">
                        <label for="email">{% lang admin_phone = 'Phone' %}</label>
                        <input type="text" class="form-control" name="profile[phone]" placeholder="+84-24-0123-4567" value="{{ admin.profile.getPhone }}">
                    </div>
                </div>
                <div class="col-lg-6 col-xs-6">
                    <div class="form-group">
                        <label for="email">{% lang admin_email = 'Email' %}</label>
                        <input type="email" class="form-control" name="profile[email]" placeholder="" value="{{ admin.profile.getEmail }}">
                        <p class="help-block">{% lang admin_email_help = 'Nhập vào đúng địa chỉ email để thuận tiện cho việc lấy lại mật khẩu.' %}</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <div class="form-group">
                        <label>{% lang admin_address = 'Địa chỉ' %}</label>
                        <textarea name="profile[address]" class="form-control">{{ admin.profile.getAddress }}</textarea>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-group">
                        <label>{% lang admin_profile_intro = 'Giới thiệu' %}</label>
                        <textarea name="profile[intro]" class="form-control">{{ admin.profile.getIntro }}</textarea>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="form-group">
                <label>{% lang admin_status = 'Trạng thái' %}</label>
                <div class="checkbox">
                    <input type="hidden" name="profile[status]" value="0">
                    <input type="checkbox" id="status" name="profile[status]" class="minimal" value="1" {% if not admin.profile or admin.profile.getStatus %} checked {% endif %}> {% lang admin_active = 'Kích hoạt' %}
                </div>
            </div>
            <div class="form-group">
                {% fileinput 'profile' = admin.profile.getId group='image' %}
            </div>
        </div>
    </div>
</div>
