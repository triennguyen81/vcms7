<form id="frm-profile" name="frm" role="form" action="{{ BASE_URL }}profile/quicksave" method="post">
<div id="modal-profile" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">
                <i class="fa fa-plus-circle text-light-blue"></i>
                {% lang profile_modal_create_title = 'Tạo nhanh người dùng mới' %}
                </h4>
            </div>
            <div class="modal-body">
                <div id="profile-modal-error" class="alert alert-danger alert-dismissible" style="display: none;">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <h4><i class="icon fa fa-ban"></i> {% lang global_error_header = 'Có lỗi xảy ra!' %}</h4>
                    <div id="profile-modal-error-message"></div>
                </div>
                  <div class="box">
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="first-name">{% lang profile_firstname = 'Tên' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                                    <input type="text" class="form-control" id="first-name" name="first_name" placeholder="" required>
                                    <p class="help-block">{% lang profile_firstname_help = 'Tên của bạn. Ví dụ: Tony.' %}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="last_name">{% lang profile_lastname = 'Họ' %}</label>
                                    <input type="text" class="form-control" id="last_name" name="last_name" placeholder="">
                                    <p class="help-block">{% lang profile_lastname_help = 'Họ và chữ lót. Ví dụ: Nguyễn Văn.' %}</p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">{% lang profile_phone = 'Điện thoại' %}</label>
                                    <input type="text" class="form-control" id="phone" name="phone" placeholder="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">{% lang profile_email = 'Email' %}</label>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="{% lang profile_email_placeholder = 'email@vietsol.net' %}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="address">{% lang profile_address = 'Địa chỉ' %}</label>
                                    <input type="text" class="form-control" id="address" name="address" placeholder="{% lang noedit profile_address_placeholder = 'Số nhà Tên Đường, Phường/Xã, Quận/Huyện, Tỉnh/Thành' %}">
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="status" value="1">
                    </div>
                    <!-- /.box-body -->
                <!-- /.box-footer-->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="pull-left btn btn-default" data-dismiss="modal">{% lang global_btn_cancel = 'Bỏ qua' %}</button>
                <button type="submit" class="btn btn-primary">{% lang global_btn_add = 'Thêm' %}</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
</form>
