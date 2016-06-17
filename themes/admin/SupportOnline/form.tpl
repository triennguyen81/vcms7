<form method="post" action="{{ MODULE_URL }}save/{{ data.getId ? data.getId }}">
    <div id="frm-support" class="modal fade" role="dialog">
          <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">
                    {% if data.getId %}
                        <i class="fa fa-edit text-light-blue"></i> {% lang supportonline_edit = "Chỉnh sửa thông tin" %}
                    {% else %}
                        <i class="fa fa-plus-circle text-light-blue"></i> {% lang supportonline_add = "Thêm nhân sự mới" %}
                    {% endif %}</h4>
                  </div>
                  <div class="modal-body">
                    <div class="box">
                        <div class="box-body">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{% lang global_name = "Tên" %} <small class="label bg-red">{% lang global_required = "Bắt buộc" %}</small></label>
                                    <input tabindex=1 class="form-control" type="text" name="support_online_name" value="{{ data.getName }}" />
                                </div>
                                <div class="form-group">
                                    <label>{% lang supportonline_phone = "Điện thoại" %}</label>
                                    <input tabindex=3 class="form-control" type="text" name="support_online_phone" value="{{ data.getPhone }}" />
                                </div>
                                <div class="form-group">
                                    <label>{% lang supportonline_skype = "Skype" %}</label>
                                    <input tabindex=5 class="form-control" type="text" name="support_online_skype" value="{{ data.getSkype }}" />
                                </div>
                                <div class="form-group">
                                    <label>{% lang supportonline_zalo = "Zalo" %}</label>
                                    <input tabindex=5 class="form-control" type="text" name="support_online_zalo" value="{{ data.getZalo }}" />
                                </div>
                                <div class="form-group">
                                    <label for="support_online_labels">{% lang supportonline_dep = "Phòng ban/Bộ phận" %} <small class="label bg-red"></small></label>
                                    {% set fieldName = 'support_online_labels' %}
                                    {% include 'Label/checklist.tpl' %}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{% lang supportonline_email = "Email" %}</label>
                                    <input tabindex=2 class="form-control" type="text" name="support_online_email" value="{{ data.getEmail }}" />
                                </div>
                                <div class="form-group">
                                    <label>{% lang supportonline_mobile = "Di động" %}</label>
                                    <input tabindex=4 class="form-control" type="text" name="support_online_mobile" value="{{ data.getMobile }}" />
                                </div>
                                <div class="form-group">
                                    <label>{% lang supportonline_yahoo = "Yahoo" %}</label>
                                    <input tabindex=6 class="form-control" type="text" name="support_online_yahoo" value="{{ data.getYahoo }}" />
                                </div>
                                <div class="form-group">
                                    <label>{% lang supportonline_viber = "Viber" %}</label>
                                    <input tabindex=6 class="form-control" type="text" name="support_online_viber" value="{{ data.getViber }}" />
                                </div>
                                <div class="form-group">
                                    <label>{% lang supportonline_order = "Thứ tự" %}</label>
                                    <input type="text" class="form-control" name="support_online_order" value="{{ data.getOrder }}" />
                                </div>
                                <div class="form-group">
                                    <label>{% lang global_status = "Trạng thái" %}</label>
                                    <div class="radio">
                                        <label class="no-padding">
                                            <input class="minimal" type="radio" name="support_online_status" value="1"{{ data.getStatus or data.getStatus is not defined ? 'checked="checked"' }} /> {% lang global_enable = "Kích hoạt" %}
                                        </label>
                                    </div>
                                    <div class="radio">
                                        <label class="no-padding">
                                            <input class="minimal" type="radio" name="support_online_status" value="0"{{ data.getStatus is defined and data.getStatus == 0 ? 'checked="checked"' }} /> {% lang global_disable = "Vô hiệu hóa" %}
                                        </label>
                                    </div>
                                </div>
                            </div>

                        </div><!-- .box-body -->
                    </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="pull-left btn btn-primary">{% if edit %}{% lang project_btn_edit = "Chỉnh sửa" %}{% else %}{% lang project_btn_add = "Thêm" %}{% endif %}</button>
                  <button type="button" class="btn btn-default" {% if edit %}onclick="location.href='{{ MODULE_URL }}'"{% else %}data-dismiss="modal"{% endif %}>{% lang project_form_close = "Bỏ qua" %}</button>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->
</form>
