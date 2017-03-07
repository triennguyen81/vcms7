{% if ADMIN.hasPermission('rest/index') %}
<div class="col-md-4">
    <form action="{{ MODULE_URL }}{% if not edit %}index{% else %}edit{% endif %}" method="post">
    <div class="box box-info">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">{% if not edit %}{% lang rest_create = "Tạo REST mới" %}
                {% else %}{% lang rest_edit = "Chỉnh Sửa: " %}<b>{{ data.getName }}</b>{% endif %}
            </h3>
        </div>
        <div class="box-body">
            {% if data.getId %}<input type="hidden" name="rests_id" value="{{ data.getId }}" />{% endif %}
            <div class="form-group">
                <label>{% lang rest_name = "Tên" %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                <input type="text" class="form-control" name="rests_name" value="{{ data.getName }}" />
                <p class="help-block">{% lang rest_name_help = "Tên tài khoản REST. Nên đặt tên hệ thống truy cập hoặc Khách hàng để ghi nhớ khi tìm kiếm." %}</p>
            </div>
            <div class="form-group">
                <label>{% lang rest_description = "Mô tả" %}</label>
                <textarea class="form-control" name="rests_description">{{ data.getDescription }}</textarea>
                <p class="help-block">{% lang rest_description_help = "Mô tả hệ thống. Dành để dễ nắm bắt thông tin nhanh về hệ thống." %}</p>
            </div>
            <div class="form-group">
                <label>{% lang rest_secure = "Mã bảo mật" %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                <div class="input-group">
                    <input id="rest-secure" type="text" class="form-control" name="rests_secure" value="{{ data.getSecure }}" />
                    <span class="input-group-btn">
                        <button id="generate-btn" type="button" class="btn btn-info btn-flat">{% lang rest_secure_generate_btn = "Tạo ngẫu nhiên" %}</button>
                    </span>
                </div>
                <p class="help-block">{% lang rest_secure_help = "Tối đa 32 ký tự. Dành để chứng thực hệ thống hợp lệ hay không." %}</p>
            </div>
            <div class="form-group">
                <button type="button" class="btn btn-info" data-toggle="modal" data-target="#modal-website">{% lang rest_add_website = "Thêm website" %}</button>
                <div id="website-container">
                </div>
            </div>
            <div class="form-group">
                <label>{% lang rest_status = "Trạng thái" %}</label>
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="rests_status" value="1"{{ data.getStatus or not edit ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = "Kích hoạt" %}
                    </label>
                </div>
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="rests_status" value="0"{{ data.getStatus == 0 and edit ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = "Vô hiệu hóa" %}
                    </label>
                </div>
            </div>
        </div><!-- .box-body -->
        <div class="box-footer">
            <button type="submit" name="submit" class="btn btn-primary">
                {% if not edit %}{% lang rest_add_btn = "Thêm" %}
                {% else %}{% lang rest_edit_btn = "Sửa" %}{% endif %}
            </button>
            {% if not edit %}<button type="reset" class="btn btn-default pull-right">{% lang global_cancel_btn = "Bỏ qua" %}</button>
            {% else %}<a href="{{ MODULE_URL }}" class="btn btn-default pull-right">{% lang global_cancel_btn = "Bỏ qua" %}</a>{% endif %}
        </div><!-- .box-footer -->
    </div>
    </form>
</div>
<div id="modal-website" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">
                    <i class="fa fa-plus-circle text-light-blue"></i>
                    {% lang rest_add_website = "Thêm website vào REST" %}
                </h4>
            </div>
            <div class="modal-body">
                  <div class="box">
                    <div class="box-body">
                        <form id="frm-add-website">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label>{% lang rest_website_address = "Địa chỉ website" %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                                    <input id="website-address" type="text" class="form-control" name="website_address" placeholder="" value="" />
                                    <p class="help-block">{% lang rest_website_address_help = "Ví dụ: http://www.vietsol.net/" %}</p>
                                </div>
                            </div>
                            <div class="col-md-4"><label>{% lang rest_status = "Trạng thái" %}</label>
                                <div class="checkbox">
                                    <input id="website-status" type="checkbox" name="website_status" class="minimal" value="1" checked> {% lang rest_website_active = "Kích hoạt" %}
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{% lang rest_website_ip = "Địa chỉ IP" %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                                    <input id="website-ip" type="text" class="form-control" name="website_ip" placeholder="" value="" />
                                    <p class="help-block">{% lang rest_website_ip_help = "Địa chỉ IPv4 hoặc IPv6." %}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>{% lang rest_website_limit = "Giới hạn" %}</label>
                                    <input id="website-limit" type="text" class="form-control" name="website_limit" placeholder="" value="" />
                                    <p class="help-block">{% lang rest_website_limit_help = "Giới hạn số request trong tháng." %}</p>
                                </div>
                            </div>
                        </div>
                        </form>
                    </div>
                    <!-- /.box-body -->
                <!-- /.box-footer-->
                </div>
            </div>
            <div class="modal-footer">
                <button id="add-website-btn" type="button" class="pull-left btn btn-primary">{% lang rest_add_btn = "Thêm" %}</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">{% lang global_cancel_btn = "Bỏ qua" %}</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
{% endif %}
