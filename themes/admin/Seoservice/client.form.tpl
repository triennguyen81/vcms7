{% hasperm 'seoservice/client/create' %}
<div class="col-md-12">
    <hasperm>
        <form action="{{ MODULE_URL }}save/{{ client.getId?client.getId:'' }}" method="post">
        <div class="box box-info{% if not client.getId %} collapsed-box{% endif %}">
            <div class="box-header with-border">
                {% if not client.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
                {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
                <h3 class="box-title">{% if not client.getId %}{% lang seoservice_create_client = 'Thêm khách hàng mới' %}
                    {% else %}{% lang seoservice_edit_client = 'Chỉnh Sửa' %}: <b>{{ client.getName }}</b>{% endif %}
                </h3>
                <div class="box-tools pull-right">
                    <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-{% if not edit %}plus{% else %}minus{% endif %}"></i></button>
                    <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
                </div>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label>{% lang seoservice_client_name = 'Tên' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                        <input type="text" class="form-control" name="name" value="{{ client.getName }}" />
                    </div>
                    <div class="col-md-4 form-group">
                        <label>{% lang seoservice_client_email = 'Email' %}</label>
                        <input type="text" class="form-control" name="email" value="{{ client.getEmail }}" />
                    </div>
                    <div class="col-md-4 form-group">
                        <label>{% lang seoservice_client_phone = 'Điện thoại' %}</label>
                        <input type="text" class="form-control" name="phone" value="{{ client.getPhone }}" />
                    </div>
                </div>
                <div class="form-group">
                    <label>{% lang seoservice_client_address = 'Địa chỉ' %}</label>
                    <textarea name="address" class="form-control">{{ client.getAddress }}</textarea>
                </div>
                <div class="form-group">
                    <button type="button" class="btn btn-info" data-toggle="modal" data-target="#modal-website">{% lang seoservice_add_website = 'Thêm website' %}</button>
                    <div id="website-container">
                    </div>
                </div>
            </div><!-- .box-body -->
            <div class="box-footer">
                <button type="submit" name="submit" class="btn btn-primary">
                    {% if not client.getId %}{% lang global_btn_add = 'Thêm' %}
                    {% else %}{% lang global_btn_edit = 'Sửa' %}{% endif %}
                </button>
                {% if not client.getId %}<button type="reset" class="btn btn-default pull-right">{% lang global_btn_cancel = 'Bỏ qua' %}</button>
                {% else %}<a href="{{ MODULE_URL }}" class="btn btn-default pull-right">{% lang global_btn_cancel = 'Bỏ qua' %}</a>{% endif %}
            </div><!-- .box-footer -->
        </div>
        </form>
    </hasperm>
</div>
<div id="modal-website" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">
                    <i class="fa fa-plus-circle text-light-blue"></i>
                    {% lang seoservice_client_add_website = 'Thêm website khách hàng' %}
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
                                    <input id="website-name" type="text" class="form-control" name="website_name" placeholder="" value="" />
                                    <p class="help-block">{% lang seoservice_client_website_address_help = 'Ví dụ: Viet Solution' %}</p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>{% lang seoservice_website_domain = 'Tên miền' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                                    <input id="website-domain" type="text" class="form-control" name="website_domain" placeholder="" value="" />
                                    <p class="help-block">{% lang seoservice_website_domain_help = 'Ví dụ: vietsol.net' %}</p>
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
                <button id="add-website-btn" type="button" class="pull-left btn btn-primary">{% lang global_btn_add = 'Thêm' %}</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">{% lang global_btn_cancel = 'Bỏ qua' %}</button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
{% endperm %}
