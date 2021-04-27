{% extends 'layout.tpl' %}

{% block custom_css %}{% endblock %}

{% block header %}
{% if type == 1 %}
    {% lang business_service_header = 'Dịch vụ CNTT' %} 
    {% else %}
        {% lang business_product_header = 'Sản phẩm CNTT' %} 
    {% endif %}
{% endblock %}

{% block body %}
<div class="col-md-12">
    <div class="box ">
        
        <div class="box-body">
            <form action="{{ MODULE_URL }}searchservice" method="post">
                <div class="row">
                    <div class="col-md-3">
                        <input name="title" type="text" class="form-control" placeholder="{% lang noedit business_service_search_name_placeholder = 'Nhập vào tên doanh nghiệp' %}" value="{{ REQUEST.get('title') }}" />
                    </div>
                    <div class="col-md-1">
                        <div class="btn-group">
                            <button type="submit" class="btn btn-primary btn-search">{% lang business_search_button = 'Tìm' %}</button>
                        </div>
                    </div>
                </div>
                </form>

        </div>
    </div>
</div>
<div class="col-md-12">
    <form id="frm-business-list" action="{{ MODULE_URL }}MultiUpdate" method="post">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">
                {% lang business_service_list = 'Danh sách DV CNTT' %}
            </h3>
            <div class="pull-right">
                <a class="btn btn-info" title="{% lang housing_import_excel = 'Nhập sản phẩm qua file Excel' %}" data-toggle="modal" data-target="#modal-import" href="#"><i class="fa fa-upload"></i> Import</a>
                    <a href="{{ MODULE_URL }}addservice" class="btn btn-primary"><i class="fa fa-plus"></i> 
                    {% lang business_service_add = 'Thêm DV CNTT' %}</a>
            </div>
        </div>
        <div class="box-body table-responsive no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th>{% lang global_order_number = 'STT' %}</th>
                    <th style="width:15%">{% lang global_name = 'Tên' %}</th>
                    <th style="width:10%">{% lang business_service_group = 'Nhóm' %}</th>
                    <th>{% lang business_year_make = 'Năm phát hành' %}</th>
                    <th>{% lang business_market = 'Thị trường' %}</th>
                    <th style="width:15%">{% lang business_supplier = 'Nhà cung cấp' %}</th>
                    <th style="width:20%">{% lang global_description = 'Mô tả' %}</th>
                    <th style="width:15%">{% lang business_customer = 'Khách hàng tiêu biểu' %}</th>
                    <th style="width: 60px">{% lang business_status = 'Trạng thái' %}</th>
                    <th style="width: 20px">{% lang business_edit_action = 'Sửa' %}</th>
                    <th style="width: 20px">{% lang business_delete_action = 'Xoá' %}</th>
                </tr>
                {% set stt = (REQUEST.get('page'))*(PAGING.pageSize) %}
                {% for row in services %}
                <tr>
                    <td><b>{{ stt + loop.index }}</b></td>
                    <td><b>{{ row.getName }}</b></td>
                    <td>{{ row.getGroup.getName }}</td>
                    <td>{{ row.getYear }}</td>
                    <td>
                        {{row.getMarket}}
                    </td>
                    <td>{{ row.getSupplier.getName }}</td>
                    <td>{{ row.getDescription }}</td>
                    <td>{{ row.getCustomer }}</td>
                    <td><a class="vs-status" data-extend="service" data-id="{{ row.getId }}" data-status={{ row.getStatus?'true':'false' }} href="#" title="{% if row.getStatus %}{% lang global_btn_status_enable = 'Trạng thái đang được bật, bấm vào đây để TẮT' %}{% else %}{% lang global_btn_status_disable = 'Trạng thái đang được tắt, bấm vào đây để BẬT' %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ row.getStatus?'on':'off' }}"></i></a></td>
                    <td><a href="{{ MODULE_URL }}editservice/{{ row.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                    <td>
                    <a data-url="{{ MODULE_URL }}deleteservice/{{ row.getId }}" data-title="{{ row.getAddress }}" data-toggle="modal" data-target="#modal-confirm" href="#" class="btn btn-danger"><i class="fa fa-close"></i></a>
                    </td>
                </tr>
                {% endfor %}
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            
            {% include 'partials/paging.tpl' %}
        </div>
    </div><!-- .box-info -->
    </form>
</div>
{% include "Business/form.import.tpl" %}
{% endblock %}
{% block custom_js %}
{% include 'partials/modal.confirm.tpl' %}

{% endblock %}
