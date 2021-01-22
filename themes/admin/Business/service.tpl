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
                    <th>{% lang global_name = 'Tên' %}</th>
                    <th>{% lang business_service_group = 'Nhóm' %}</th>
                    <th>{% lang business_year_make = 'Năm phát hành' %}</th>
                    <th>{% lang business_market = 'Thị trường' %}</th>
                    <th>{% lang business_supplier = 'Nhà cung cấp' %}</th>
                    <th>{% lang global_description = 'Mô tả' %}</th>
                    <th>{% lang business_customer = 'Khách hàng tiêu biểu' %}</th>
                    <th style="width: 80px">{% lang business_status = 'Trạng thái' %}</th>
                    <th style="width: 40px">{% lang business_edit_action = 'Sửa' %}</th>
                    <th style="width: 40px">{% lang business_delete_action = 'Xoá' %}</th>
                </tr>
                {% for row in services %}
                <tr>
                    <td><b>{{ row.getName }}</b></td>
                    <td>{{ row.getGroup.getName }}</td>
                    <td>{{ row.getYear }}</td>
                    <td>
                        {% if row.getMarket == 1 %}
                            {% lang business_market_national = 'trong nước' %}
                        {% endif %}
                        {% if row.getMarket == 2 %}
                            {% lang business_market_international = 'Nước ngoài' %}
                        {% endif %}
                        {% if row.getMarket == 3 %}
                            {% lang business_market_worldwide = 'Toàn cầu' %}
                        {% endif %}
                    </td>
                    <td>{{ row.getSupplier.getName }}</td>
                    <td>{{ row.getDescription }}</td>
                    <td>{{ row.getCustomer }}</td>
                    <td><a class="vs-status" data-id="{{ row.getId }}" data-status={{ row.getStatus?'true':'false' }} href="#" title="{% if row.getStatus %}{% lang global_btn_status_enable = 'Trạng thái đang được bật, bấm vào đây để TẮT' %}{% else %}{% lang global_btn_status_disable = 'Trạng thái đang được tắt, bấm vào đây để BẬT' %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ row.getStatus?'on':'off' }}"></i></a></td>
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
