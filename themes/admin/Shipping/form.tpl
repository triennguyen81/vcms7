{% extends 'layout.tpl' %}
{% block header %}{% lang shipping_header = 'Quản lý Phí ship' %}{% endblock %}
{% block custom_css %}
<style type="text/css">
.date-picker[readonly],
.special-picker[readonly] {
    background-color: #fff;
}
</style>
{% endblock custom_css %}
{% block body %}
<div class="col-md-12">
    <form id="frm-shipping" name="frm-shipping" role="form" action="{{ MODULE_URL }}save/{{ shipping.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}{{ REQUEST.get('back') ? '&back=' ~ REQUEST.get('back') }}" method="post" enctype="multipart/form-data">
        {# Shipping is actually a virtual shipping #}
        <input type="hidden" name="type" value="{{ constant('VSProductType::VIRTUAL') }}" />
        <input type="hidden" name="has_weight" value="0" />
        <input type="hidden" name="visibility" value="{{ constant('VSProductVisibility::NOT_INDIVIDUALLY') }}" />
        <div class="box box-info">
            <div class="box-header with-border">
            	{% if not shipping.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
                {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
                <h3 class="box-title">
                    {% if not shipping.getId %}<b>{% lang shipping_create_title = 'Tạo Phí ship mới' %}</b>
                    {% else %}{% lang shipping_edit_title = 'Chỉnh sửa Phí ship: ' %} <b>{{ shipping.getTitle }}</b>{% endif %}
                </h3>
                <div id="sticker" class="pull-right">
                    <div class="pull-right btn-group">
                        <button id="submit-btn" name="submit" type="submit" value="save" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                        <button type="button" name="cancel" class="btn btn-default" onclick="location.href='{{ MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'"><i class="fa fa-close"></i> {% lang global_cancel = 'Bỏ qua' %}</button>
                    </div>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="box-body">
                <div class="nav-tabs-custom">
                    {% if SETTING.s(REQUEST.vs(0) ~ '_show_tab', 1) %}
                    <ul class="nav nav-tabs">
                        <li class="active"><a id="tab-shipping-info" href="#shipping-info" data-toggle="tab">{% lang global_info = 'Thông tin' %}</a></li>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_allow_select_attribute', 0) %}
                        <li><a href="#shipping-attributes" data-toggle="tab">{% lang global_attribute = 'Thuộc tính' %}</a></li>
                        {% endif %}
                    </ul><!-- .nav nav-tabs -->
                    {% endif %}
                    <div class="tab-content">
                        {% include 'Shipping/form.tab.detail.tpl' %}
                        {% include 'Shipping/form.tab.attribute.tpl' %}
                    </div><!-- .tab-content -->
                </div><!-- .nav-tabs-custom -->
            </div><!-- .box-body -->
    	 	<div class="box-footer"></div><!-- .box-footer-->
    	</div><!-- .box-info -->
    </form>
</div><!-- .col-md-12 -->
{% endblock body %}
{% block custom_js %}
{% include 'Shipping/form.js.tpl' %}
{% endblock custom_js %}
