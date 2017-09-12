<div id="contact-info" class="tab-pane active">
    <div class="row">
        <div class="col-md-8">
            <div class="row">
                <div class="form-group col-md-6">
                    <label for="title">{% lang contact_name = 'Họ và Tên' %} <small class="label bg-red">{% lang contact_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="form-control inputSlug" id="name" name="name" placeholder="{% lang noedit contact_name_placeholder = "Nhập vào tên nhân viên" %}" value="{{ data.getName }}">
                    <p class="help-block">{% lang contact_name_help = "Tên nhân viên hiển thị trên trang Liên Hệ" %}.</p>
                </div>
                <div class="form-group col-md-6">
                    <label for="title">{% lang contact_postion = 'Chức vụ' %} <small class="label bg-red">{% lang contact_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="form-control inputSlug" id="postion" name="postion" placeholder="{% lang noedit contact_postion_placeholder = "Nhập vào Chức vụ" %}" value="{{ data.getPostion }}">
                    <p class="help-block">{% lang contact_postion_help = "Chức vụ hiển thị trên trang Liên Hệ" %}.</p>
                </div>
            </div>
            <div class="row">
                <div class="form-group col-md-6">
                    <label for="title">{% lang contact_phone = 'Số điện thoại' %} <small class="label bg-red">{% lang contact_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="form-control inputSlug" id="phone" name="phone" placeholder="{% lang noedit contact__placeholder = "Nhập vào Số điện thoại" %}" value="{{ data.getPhone }}">
                    <p class="help-block">{% lang contact_phone_help = "Số điện thoại hiển thị trên trang Liên Hệ" %}.</p>
                </div>
                <div class="form-group col-md-6">
                    <label for="title">{% lang contact_email = 'Email' %} <small class="label bg-red">{% lang contact_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="form-control inputSlug" id="email" name="email" placeholder="{% lang noedit contact_email_placeholder = "Nhập vào Email Hỗ Trợ" %}" value="{{ data.getEmail }}">
                    <p class="help-block">{% lang contact_temail_help = "Email Hỗ Trợ hiển thị trên trang Liên Hệ" %}.</p>
                </div>
            </div>
            <div class="row">
                <div class="form-group col-md-6">
                    <label for="title">{% lang contact_skype = 'Skype' %} <small class="label bg-red">{% lang contact_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="form-control inputSlug" id="skype" name="skype" placeholder="{% lang noedit contact_skype_placeholder = "Nhập vào Skype" %}" value="{{ data.getSkype }}">
                    <p class="help-block">{% lang contact_title_help = "Skype hiển thị trên trang Liên Hệ" %}.</p>
                </div>
                <div class="form-group col-md-6">
                    <label for="title">{% lang contact_other = 'Khác' %}</label>
                    <input type="text" class="form-control inputSlug" id="other" name="other" placeholder="{% lang noedit contact_other_placeholder = "Thông tin khác" %}" value="{{ data.getOther }}">
                    <p class="help-block">{% lang contact_other_help = "Thông tin khác hiển thị trên trang Liên Hệ" %}.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            
            {% if SETTING.s(REQUEST.vs(0) ~ '_show_categories', 1) %}
                <div class="form-group">
                    <label>{% lang contact_categories_id = 'Phòng Ban' %} <small class="label bg-red">{% lang contact_required = 'Bắt buộc' %}</small></label>
                    {% set categoryPrefix = 'contacts_' %}
                    {% include 'Category/checklist.tpl' %}
                </div>
            {% endif %}
            
        </div>
    </div>
</div>
