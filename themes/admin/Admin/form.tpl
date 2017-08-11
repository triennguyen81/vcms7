<form id="frm" name="frm" role="form" action="{{ MODULE_URL }}save/{{ admin.id }}" method="post">
<div id="frm-admin" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">
                {% if not admin.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
                    {% lang admin_create_title = "Tạo người dùng mới" %}
                {% else %}<i class="fa fa-edit text-light-blue"></i>
                    {% lang admin_edit_title = 'Chỉnh sửa thông tin: ' %} <b>{{ admin.getEmail }}</b>{% endif %}
                </h4>
            </div>
            <div class="modal-body">
                  <div class="box">
                    <div class="box-body">
                        <div class="row">
                        <div class="col-md-12" id="frm_userAvatar">
                            {% if admin.getUserAvatar is not empty %}
                            <div class="thumbnail avatar">
                                <img src="{{ admin.getUserAvatar }}" class="img-responsive">
                            </div>
                            {% endif %}
                                <div class="form-group">
                                    <label for="avatar">{% lang admin_avatar = 'Avatar' %} </label>
                                    <div class="input-group">
                                    <input id="userAvatar" type="text" name="userAvatar" value="{{ admin.getUserAvatar }}" class="form-control">
                                    <span class="input-group-btn">
                                        <a href="{{ REQUEST.r }}file/index/&call-from=avatar&type=image&setting=userAvatar&limit=1" class="btn btn-default" data-popup="vsbox" data-type="iframe" data-title="{% lang noedit file_list = 'Danh sách file' %}" title="{% lang noedit file_list = 'Danh sách file' %}">
                                            <i class="fa fa-image"></i>
                                        </a>
                                    </span>
                                     </div>
                                    
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">{% lang admin_email = 'Email' %} <small class="label bg-red">{% lang admin_required = 'Bắt buộc' %}</small></label>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="" value="{{ admin.getEmail }}">
                                    <p class="help-block">{% lang admin_email_help = "Nhập vào đúng địa chỉ email để thuận tiện cho việc lấy lại mật khẩu." %}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="languages_id">{% lang admin_language = 'Ngôn ngữ' %}</label>
                                    <select style="width: 100%" class="form-control select2" name="languages_id">
                                        {% for language in languages %}
                                        <option value="{{ language.getId }}"{% if language.getId == admin.getLanguagesId %} selected{% endif %}>{{ language.getNative }}</option>
                                        {% endfor %}
                                    </select>
                                    <p class="help-block">{% lang admin_language_help = "Ngôn ngữ sử dụng khi quản trị hệ thống." %}</p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="first_name">{% lang admin_first_name = 'Tên' %} <small class="label bg-red">{% lang admin_required = 'Bắt buộc' %}</small></label>
                                    <input type="text" class="form-control" id="first_name" name="first_name" placeholder="" value="{{ admin.getFirstName }}" required>
                                    <p class="help-block">{% lang admin_firstname_help = "Tên của bạn. Ví dụ: Tony." %}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="last_name">{% lang admin_last_name = 'Họ' %}</label>
                                    <input type="text" class="form-control" id="last_name" name="last_name" placeholder="" value="{{ admin.getLastName }}">
                                    <p class="help-block">{% lang admin_lastname_help = "Họ và chữ lót. Ví dụ: Nguyễn Văn." %}</p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password">{% lang admin_password = 'Mật khẩu' %}{% if not edit %} <small class="label bg-red">{% lang admin_required = 'Bắt buộc' %}</small>{% endif %}</label>
                                    <input type="password" class="form-control" id="password" name="password" placeholder="">
                                    <p class="help-block">{% lang admin_password_help = "Tối thiểu 6 ký tự." %}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="confirm_password">{% lang admin_confirm_password = 'Nhập lại Mật khẩu' %}{% if not edit %} <small class="label bg-red">{% lang admin_required = 'Bắt buộc' %}</small>{% endif %}</label>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="">
                                    <p class="help-block">{% lang admin_confirmpass_help = "Nhập mật khẩu bạn đã nhập trước đó." %}</p>
                                </div>
                            </div>
                        </div>
                        {% if groups %}
                        <div class="form-group">
                            <label for="group_ids[]">{% lang admin_group = 'Nhóm' %}</label>
                            <select class="form-control" name="group_ids[]" multiple="multiple">
                            {% for group in groups %}
                                <option value="{{ group.getId }}"{% if admin.isInGroup(group.getId) %} selected{% endif %}>{{ group.getTitle }}</option>
                            {% endfor %}
                            </select>
                            <p class="help-block">{% lang admin_group_help = "Bấm chọn nhóm cho quản trị viên. Bấm chuột và giữ Shift nếu muốn chọn nhiều nhóm trong cùng một dãy liên tiếp hoặc giữ Ctrl nếu muốn chọn nhóm ở cách nhau." %}</p>
                        </div>
                        {% endif %}
                        {% if roles %}
                        <div class="form-group">
                            <label for="group_ids[]">{% lang admin_roles = 'Nhóm quyền' %}</label>
                            <select class="form-control" name="role_ids[]" multiple="multiple">
                            {% for role in roles %}
                                <option value="{{ role.getId }}"{% if admin.hasRole(role.getId) %} selected{% endif %}>{{ role.getTitle }}</option>
                            {% endfor %}
                            </select>
                            <p class="help-block">{% lang admin_role_help = "Bấm chọn nhóm quyền cho quản trị viên. Tính năng tương tự như chọn nhóm quản trị viên." %}</p>
                        </div>
                        {% endif %}
                        <div class="row">
                            <div class="col-xs-6"><label>{% lang admin_status = 'Trạng thái' %}</label>
                                <div class="checkbox">
                                    <input type="hidden" name="status" value="0">
                                    <input type="checkbox" id="status" name="status" class="minimal" value="1" {% if not data or admin.getStatus %} checked {% endif %}> {% lang admin_active = 'Kích hoạt' %}
                                </div>
                            </div>
                            <div class="col-xs-6"><label>{% lang admin_force_change_password = "Yêu cầu thay đổi mật khẩu" %}</label>
                                <div class="checkbox">
                                    <input type="hidden" name="force_change_password" value="0">
                                    <input type="checkbox" name="force_change_password" class="minimal" value="1" {% if not data or admin.getForceChangePassword %} checked {% endif %}> {% lang admin_active = 'Kích hoạt' %}
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.box-body -->
                <!-- /.box-footer-->
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="pull-left btn btn-primary">{% if admin.getId %}{% lang global_btn_edit = "Chỉnh sửa" %}{% else %}{% lang global_btn_add = "Thêm" %}{% endif %}</button>
                <button type="button" class="btn btn-default" {% if admin.getId %}onclick="location.href='{{ MODULE_URL }}'"{% else %}data-dismiss="modal"{% endif %}>{% lang global_btn_cancel = "Bỏ qua" %}</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
</form>
