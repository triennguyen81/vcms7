{% extends 'layout.tpl' %}
{% block header %}{% lang seoservice_quotation_create_header = 'Báo giá SEO' %} {% endblock %}
{% block body %}
<div class="col-md-12">
    <form enctype="multipart/form-data" action="{{ MODULE_URL }}quotation" method="post">
    <div class="box box-info">
        <div class="box-header with-border">
            <i class="fa fa-plus-circle text-light-blue"></i>
            <h3 class="box-title">{% lang seoservice_create_quotation = 'Tạo báo giá mới' %}</h3>
        </div>
        <div class="box-body">
            <div class="row">
                <div class="col-md-4 form-group">
                    <label>{% lang seoservice_new_client_name = 'Nhập tên khách hàng mới' %}  <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                    <input name="client_name" type="text" class="form-control" />
                </div>
                <div class="col-md-4 form-group">
                    <label>{% lang seoservice_or_select_client = 'Hoặc' %}</label>
                    <select name="client_id" class="vs-select form-control">
                        <option value="0">{% lang seoservice_select_client ="Chọn khách hàng" %}</option>
                        {% for client in clients %}
                        <option value="{{ client.getId }}">{{ client.getName }}</option>
                        {% endfor %}
                    </select>
                </div>
                <div class="col-md-4 form-group">
                    <label>{% lang seoservice_website_domain = 'Tên miền' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="form-control" name="website_domain" />
                </div>
                <div class="col-md-4 form-group">
                    <label>Google</label>
                    <select name="google" class="vs-select form-control">
                        <option value="com">Google.com</option>
                        <option value="com.vn" selected>Google.com.vn</option>
                    </select>
                    <p class="help-block">Không cần quan tâm nếu file upload đã có vị trí từ khóa.</p>
                </div>
                <div class="col-md-4 form-group">
                    <label>Ngôn ngữ</label>
                    <select name="language" class="vs-select form-control">
                        <option value="vi">Tiếng Việt</option>
                        <option value="en">Tiếng Anh</option>
                    </select>
                    <p class="help-block">Không cần quan tâm nếu file upload đã có vị trí từ khóa.</p>
                </div>
                <div class="col-md-4 form-group">
                    <label>{% lang seoservice_file = 'Upload file excel' %}  <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                    <input name="keyword_file" type="file" class="form-control" />
                </div>
            </div>
        </div><!-- .box-body -->
        <div class="box-footer">
            <button type="submit" name="submit" class="btn btn-primary">{% lang seoservice_btn_create_quotation = 'Tạo báo giá' %}</button>
            <a href="{{ MODULE_URL }}" class="btn btn-default pull-right">{% lang global_btn_cancel = 'Bỏ qua' %}</a>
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
                    {% lang seoservice_add_website = 'Thêm website vào tài khoản khách hàng' %}
                </h4>
            </div>
            <div class="modal-body">
                  <div class="box">
                    <div class="box-body">
                        <form id="frm-add-website">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>{% lang seoservice_website_name = 'Tên website' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                                    <input id="website-name" required type="text" class="form-control" name="website_name" placeholder="" value="" />
                                    <p class="help-block">{% lang seoservice_website_name_help = 'Ví dụ: Viet Solution' %}</p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>{% lang seoservice_website_domain = 'Tên miền' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                                    <input id="website-domain" required type="text" class="form-control" name="website_ip" placeholder="" value="" />
                                    <p class="help-block">{% lang rest_website_ip_help = 'Địa chỉ IPv4 hoặc IPv6.' %}</p>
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
                <button id="add-website-btn" type="button" class="pull-left btn btn-primary">{% lang rest_add_btn = 'Thêm' %}</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">{% lang global_btn_cancel = 'Bỏ qua' %}</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
{% endblock %}
