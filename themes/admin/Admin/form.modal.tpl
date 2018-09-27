<form id="frm-admin" name="frm" role="form" action="{{ BASE_URL }}admin/quicksave" method="post">
<div id="modal-admin" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">
                <i class="fa fa-plus-circle text-light-blue"></i>
                {% lang admin_modal_create_title = 'Tạo nhanh người dùng mới' %}
                </h4>
            </div>
            <div class="modal-body">
                <div id="admin-modal-error" class="alert alert-danger alert-dismissible" style="display: none;">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <h4><i class="icon fa fa-ban"></i> {% lang global_error_header = 'Có lỗi xảy ra!' %}</h4>
                    <div id="admin-modal-error-message"></div>
                </div>
                  <div class="box">
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">{% lang admin_email = 'Email' %} <small class="label bg-red">{% lang admin_required = 'Bắt buộc' %}</small></label>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="{% lang admin_email_placeholder = 'email@vietsol.net' %}">
                                    <p class="help-block">{% lang admin_email_help = 'Nhập vào đúng địa chỉ email để thuận tiện cho việc lấy lại mật khẩu.' %}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label>{% lang admin_force_change_password = 'Yêu cầu thay đổi mật khẩu' %}</label>
                                <div class="checkbox">
                                    <input type="hidden" name="force_change_password" value="0">
                                    <input id="admin-force-change-password" type="checkbox" name="force_change_password" class="minimal" value="1" checked> {% lang admin_active = 'Kích hoạt' %}
                                </div>
                                <p class="help-block">{% lang admin_force_change_password_help = 'Người dùng này phải thay đổi mật khẩu ở lần đăng nhập sau.' %}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="first_name">{% lang admin_first_name = 'Tên' %} <small class="label bg-red">{% lang admin_required = 'Bắt buộc' %}</small></label>
                                    <input type="text" class="form-control" id="first_name" name="first_name" placeholder="" required>
                                    <p class="help-block">{% lang admin_firstname_help = 'Tên của bạn. Ví dụ: Tony.' %}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="last_name">{% lang admin_last_name = 'Họ' %}</label>
                                    <input type="text" class="form-control" id="last_name" name="last_name" placeholder="">
                                    <p class="help-block">{% lang admin_lastname_help = 'Họ và chữ lót. Ví dụ: Nguyễn Văn.' %}</p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password">{% lang admin_password = 'Mật khẩu' %} <small class="label bg-red">{% lang admin_required = 'Bắt buộc' %}</small></label>
                                    <input type="password" class="form-control" id="password" name="password" placeholder="">
                                    <p class="help-block">{% lang admin_password_help = 'Tối thiểu 6 ký tự.' %}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="confirm_password">{% lang admin_confirm_password = 'Nhập lại Mật khẩu' %} <small class="label bg-red">{% lang admin_required = 'Bắt buộc' %}</small></label>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="">
                                    <p class="help-block">{% lang admin_confirmpass_help = 'Nhập mật khẩu bạn đã nhập trước đó.' %}</p>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="status" value="1">
                        {% if SETTING.s('admin_form_display_send_email', 1) %}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="checkbox">
                                    <input type="checkbox" name="send_mail" class="minimal" value="1"> {% lang admin_send_mail = 'Gửi email' %}
                                </div>
                                <p class="help-block">{% lang admin_send_mail_help = 'Hệ thống sẽ gửi email thông báo đến địa chỉ trên sau khi tài khoản được cập nhật.' %}</p>
                            </div>
                        </div>
                        {% endif %}
                    </div>
                    <!-- /.box-body -->
                <!-- /.box-footer-->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="pull-left btn btn-default" data-dismiss="modal"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</button>
                <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> {% lang global_btn_add = 'Thêm' %}</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
</form>
