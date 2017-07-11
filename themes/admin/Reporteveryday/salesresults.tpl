{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">
.marquee {
    color: red;
    font-size: 17px;
    font-weight: bold;
}
</style>
{% endblock custom_css %}
{% block header %}{% lang reporteveryday_header = 'Báo Cáo Kết Quả Kinh Doanh' %}{% endblock %}
{% block body %}
<!-- <div class="row"><marquee behavior="alternate" class='marquee' scrolldelay=150>{% lang global_notification = 'Để quá trình đặt hàng tự động chính xác, cần khai báo tồn kho trước khi báo cáo kết quả kinh doanh' %}</marquee></div> -->
<div class="col-md-12">
    <!-- Default box -->
    <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}salesresults" method="post" enctype="multipart/form-data">
    <div class="box">
        <div class="box-header with-border">
            <i class="fa fa-plus-circle text-light-blue text-light-red"></i>
            <h3 class="box-title">
                {% lang reporteveryday_everyday = 'Kết quả bán hàng trong ngày' %}
            </h3>
            <div id="sticker" class="pull-right">
                <div class="pull-right btn-group">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                    <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'"><i class="fa fa-reply"></i> {% lang global_cancel = 'Bỏ qua' %}</button>
                </div>
            </div>
        </div><!-- .box-header -->
        <div class="box-body">
            <div class="row">
                <div class="form-group col-sm-4">
                    <label for="title">{% lang reporteveryday_date = 'Chọn ngày' %}
                    <small class="label bg-red">{% lang reporteveryday_required = 'Bắt buộc' %}</small></label>
                    <div class="pull-right input-group">
                        <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <input id="date" readonly name="report_at" type="text" class="form-control datepicker valid" value="{{ date}}" />
                    </div>
                </div>
                <div class="form-group col-sm-4">
                    <label for="title">{% lang reporteveryday_select_store = 'Chọn cửa hàng' %}
                    <small class="label bg-red">{% lang reporteveryday_required = 'Bắt buộc' %}</small></label>
                    <select class="form-control" id="stores_id" name="stores_id">
                        <option value="">--Select store--</option>
                        {% for key, row in list_store %}
                        <option value="{{ row.getId }}">{{ row.getName }}</option>
                        {% endfor %}
                    </select>
                </div>
                <div class="form-group col-sm-4">
                    <label for="title">{% lang reporteveryday_money = 'Số tiền thu về' %}
                    <small class="label bg-red">{% lang reporteveryday_required = 'Bắt buộc' %}</small></label>
                    <div class="input-group">
                        <input type="text" class="form-control vsnumber valid" name="money" value="">
                        <span class="input-group-addon">đ</span>
                    </div>
                </div>
            </div>
            {%if products %}
            {% for key, item in products %}
            <div class="row">
                <input type="hidden" name="product[]" value="{{item.getId}}">
                <div class="form-group col-sm-3"><label>{{item.getTitle}}</label></div>
                <div class="form-group col-sm-3">
                    <label for="title">{% lang reporteveryday_price = 'Giá bán'%}</label>
                    <div class="input-group">
                        <input type="text" class="form-control vsnumber valid" name="price{{item.getId}}" readonly value="{{item.getPrice}}">
                        <span class="input-group-addon">đ</span>
                    </div>
                </div>
                <div class="form-group col-sm-3">
                    <label for="title">{% lang reporteveryday_quantity_require = 'Số lượng qui định phải bán'%}</label>
                    <div class="input-group">
                        <input type="text" class="form-control vsnumber valid" name="quantity_require{{item.getId}}" readonly>
                        <span class="input-group-addon">{{item.attribute('donvi').name}}</span>
                    </div>
                </div>
                <div class="form-group col-sm-3">
                    <label for="title">{% lang reporteveryday_quantity_sell = 'Số lượng bán ra' %}
                    <div class="input-group">
                        <input type="text" class="form-control vsnumber valid" name="quantity{{item.getId}}" value="">
                        <span class="input-group-addon">{{item.attribute('donvi').name}}</span>
                    </div>
                </div>
            </div>
            {% endfor %}
            {% endif %}
        </div><!-- .box-body -->
    </div>
    </form>
    <!-- /.box -->
</div>
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue text-light-red"></i>
            <h3 class="box-title">{% lang reporteveryday_list_input = 'Danh sách kết quả kinh doanh' %}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            {% include 'Reporteveryday/reporteveryday_list.tpl' %}
        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/date.picker.tpl' %}
{% include 'partials/confirm.tpl' %}
{% include 'Reporteveryday/form.js.tpl' %}
{% endblock custom_js %}
