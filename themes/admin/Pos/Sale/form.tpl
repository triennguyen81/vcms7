{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}assets/css/erp.css">
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}Pos/assets/css/pos.css">
{% endblock %}
{% block header %}{% lang pos_form_sale_header = 'Ghi nhận bán hàng' %}{% endblock %}
{% block body %}
<form id="frm-pos-sale" action="{{ MODULE_URL }}sale/add" method="post">
<input type="hidden" name="pos_id" value="{{ pos.getId }}" />
<div class="col-lg-12" style="max-width: 1040px">
    <div class="box box-info">
        <div class="box-header">
            <div class="pull-right btn-group">
                <a href="{{ MODULE_URL }}all" class="btn btn-default"><i class="fa fa-reply"></i> {% lang global_back = 'Quay lại' %}</a>
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
            </div>
            <i class="fa fa-sign-in text-light-blue"></i>
            <h3 class="box-title">{% lang pos_name = 'Cửa hàng' %}: <b>{{ pos.getTitle }}</b></h3>
            <p class="help-block">
                {% if pos.getPhone is not empty %}<u>{% lang pos_phone = 'Điện thoại' %}</u>: {{ pos.getPhone }}{% endif %}
                {% if pos.getAddress is not empty %}- <u>{% lang pos_address = 'Địa chỉ' %}</u>: {{ pos.getAddress }}{% endif %}
                {% if pos.getEmail is not empty %}- <u>{% lang pos_email = 'Email' %}</u>: {{ pos.getEmail }}{% endif %}
            </p>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <div class="row form-group">
                <div id="pos-sale-date" class="col-md-3 col-sm-6 col-xs-6" style="max-width: 220px;">
                    <label>{% lang pos_sale_date = 'Ngày ghi nhận' %}</label>
                    <div class="input-group">
                        <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                        </div>
                       <input type="text" placeholder="{% lang noedit pos_date_today = 'Hôm nay' %}" class="date-picker form-control" name="date" />
                    </div>
                </div>
            </div>
            <div class="col-lg-12 table-responsive">
                <table class="table table-bordered table-hover table-striped" style="max-width: 800px;">
                    <thead>
                        <tr>
                            <th style="width: 30px;">{% lang pos_no = 'STT' %}
                            <th style="min-width: 150px;">{% lang pos_product = 'Sản phẩm' %}</th>
                            <th style="width: 80px;">{% lang pos_quantity = 'Số lượng' %}</th>
                            {% hasperm 'pos/owner' %}<th style="width: 100px;">{% lang pos_price = 'Giá' %}</th>{% endperm %}
                            <th style="width: 100px;">{% lang pos_unit = 'Đơn vị tính' %}</th>
                            {% hasperm 'pos/owner' %}<th style="width: 100px;">{% lang pos_sub_total = 'Thành tiền' %}</th>{% endperm %}
                            <th style="width: 50px;">&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody>
                        {# New tracking #}
                        <tr>
                            <td class="pos-sale-product-no">1</td>
                            <td>
                                <select name="product_ids[]" style="width: 100%;" class="pos-sale-product">
                                    <option value="" selected>{% lang pos_choose_product = 'Nhập tên hoặc mã sản phẩm' %}</option>
                                </select>
                            </td>
                            <td><input name="quantities[]" type="number" class="pos-sale-product-quantity form-control" min="0" /></td>
                            {% hasperm 'pos/owner' %}
                            <td align="right">
                                <span class="pos-sale-product-price">$ 0.00</span>
                                <input type="hidden" class="pos-sale-hidden-product-price" />
                            </td>
                            {% endperm %}
                            <td align="center"><span class="pos-sale-product-unit">N/A</span></td>
                            {% hasperm 'pos/owner' %}
                            <td align="right">
                                <span class="pos-sale-product-total">$ 0.00</span>
                                <input type="hidden" class="pos-sale-hidden-product-total" />
                            </td>
                            {% endperm %}
                            <td><button type="button" class="btn-pos-sale-product-add btn btn-info" title="{% lang pos_sale_btn_add_product_title = 'Thêm sản phẩm bán' %}"><i class="fa fa-plus"></i></button></td>
                        </tr>
                    </tbody>
                    {% hasperm 'pos/owner' %}
                    <tfoot>
                        <tr>
                            <td colspan=5 align="right"><b>{% lang pos_sale_total = 'Tổng cộng' %}:</b></td>
                            <td align="right"><b id="pos-sale-total">$ 0.00</b></td>
                            <td>&nbsp;</td>
                        </tr>
                    </tfoot>
                    {% endperm %}
                </table>
            </div>
            <div class="form-group">
                <label>{% lang pos_note = 'Ghi chú' %}</label>
                <textarea rows=5 name="note" class="form-control" placeholder="{% lang pos_note_placeholder = 'Bạn cần ghi chú? Nhập nội dung tại đây...' %}"></textarea>
            </div>
        </div><!-- .box-body -->
        <div class="box-footer">
            <div class="pull-right btn-group">
                <a href="{{ MODULE_URL }}all" class="btn btn-default"><i class="fa fa-reply"></i> {% lang global_back = 'Quay lại' %}</a>
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
            </div>
        </div>
    </div><!-- .box -->
</div>
</form>
{% endblock %}
{% block custom_js %}
{% include 'partials/modal.confirm.tpl' %}
{% include 'Pos/Sale/form.js.tpl' %}
{% endblock custom_js %}
