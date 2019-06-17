{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">
.product-unit { padding: 0; }
.product-unit li { width: 100px; list-style: none; float: left; margin-right: 15px; }
.product-unit li.unit-btn { width: 20px; padding: 5px 0 0 0; }
</style>
{% endblock %}
{% block header %}{% lang product_header = 'Đơn vị sản phẩm' %}{% endblock %}
{% block body %}
<div class="col-md-12">
    <form id="frm-product" name="frm-product" role="form" action="{{ MODULE_URL }}save/{{ product.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}{{ REQUEST.get('back') ? '&back=' ~ REQUEST.get('back') }}" method="post" enctype="multipart/form-data">
        <input type="hidden" name="type" value="{{ product.getType?product.getType:productType }}" />
    <div class="box box-info">
        <div class="box-header with-border">
        	{% if not product.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not product.getId %}<b>{% lang product_create_title = 'Tạo Sản phẩm mới' %}</b>
                {% else %}{% lang product_edit_title = 'Chỉnh sửa Sản phẩm: ' %} <b>{{ product.getTitle }}</b>{% endif %}
            </h3>
            <div id="sticker" class="pull-right">
                <div class="pull-right btn-group">
                    <button id="submit-btn" name="submit" type="submit" value="save" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                    <a href="#" data-toggle="dropdown" class="btn btn-primary"><i class="fa fa-caret-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><a data-type="review" class="save-function" href="#">{% lang product_save_review = 'Chỉ lưu' %}</a></li>
                        <li><a data-type="duplicate" class="save-function" href="#">{% lang product_save_duplicate = 'Lưu & Nhân bản' %}</a></li>
                        <li><a data-type="add" class="save-function" href="#">{% lang product_save_new = 'Lưu & Tạo mới' %}</a></li>
                    </ul>
                    <button type="button" name="cancel" class="btn btn-default" onclick="location.href='{{ MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'"><i class="fa fa-close"></i> {% lang global_cancel = 'Bỏ qua' %}</button>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="box-body">
            <table class="table table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        <th style="width: 30px;">{% lang product_unit_no = 'STT' %}</th>
                        <th style="width: 250px;">{% lang product_unit_product = 'Sản phẩm' %}</th>
                        <th style="width: 116px;">{% lang product_unit_exchange_from = 'Quy đổi từ' %}</th>
                        <th>{% lang product_unit_exchange = 'Quy đổi' %}</th>
                        <th style="width: 50px;"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td><select name="targets[product_ids][]" style="width: 100%;" class="select-product">
                            <option value="" selected>{% lang pos_target_choose_product = 'Nhập tên hoặc mã sản phẩm' %}</option>
                        </select></td>
                        <td><input type="text" class="form-control" placeholder="Tên đơn vị" /></td>
                        <td><ul class="product-unit">
                            <li class="unit-quantity"><input type="number" class="form-control" placeholder="Số lượng" /></li>
                            <li class="unit-exchange-to"><input type="text" class="form-control" placeholder="Tên đơn vị" /></li>
                            <li class="unit-btn"><a href="#" class="btn-add-exchange text-green"><i class="fa fa-plus-circle"></i></a></li>
                        </ul></td>
                        <td><button title="{% lang pos_btn_add_target_title = 'Thêm chỉ tiêu sản phẩm cho cửa hàng' %}" type="button" class="btn-target-add btn btn-info"><i class="fa fa-plus"></i></button></td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan=5>
                            <p class="inline help-block">{% lang product_quick_create_help = 'Không tìm thấy trong danh sách lựa chọn ở trên?' %}</p>
                            <button data-toggle="modal" data-target="#modal-product" type="button" class="inline btn btn-info"><i class="fa fa-plus"></i> {% lang product_btn_quick_create = 'Thêm sản phẩm mới' %}</button>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div><!-- .box-body -->
	 	<div class="box-footer"></div><!-- .box-footer-->
	</div><!-- .box-info -->
    </form>
</div><!-- .col-md-12 -->
{% endblock body %}
{% block custom_js %}
{% include 'Product/Unit/form.js.tpl' %}
{% endblock custom_js %}
