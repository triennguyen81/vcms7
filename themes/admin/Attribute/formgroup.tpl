{% extends 'layout.tpl' %}
{% block header %}{% lang attribute_group_header = 'Quản lý Nhóm Thuộc tính' %}{% endblock %}
{% block custom_css %}
<style type="text/css">
    #sticker{
        right: 21px;
    }
    .sticky-wrapper{
        width: 120px
    }
</style>
{% endblock custom_css %}
{% block body %}
<div class="col-md-12">
    <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}savegroup/{{ attribute.getId }}" method="post" enctype="multipart/form-data">
    <div class="box box-info">
        <div class="box-header with-border">
        	{% if not attribute.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not attribute.getId %}<b>{% lang attribute_create_title_group = 'Tạo nhóm thuộc tính mới' %}</b>
                {% else %}{% lang attribute_edit_title_group = 'Chỉnh sửa nhóm thuộc tính: ' %} <b>{{ attribute.getTitle }}</b>{% endif %}
            </h3>
            <div id="sticker" class="pull-right">
                <button type="submit" class="btn btn-primary">{% lang attribute_save = 'Lưu' %}</button>
                <button type="button" name="cancel" class="btn btn-default" onclick="location.href='{{ MODULE_URL }}group'">{% lang attribute_cancel = 'Bỏ qua' %}</button>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="box-body">
            <div class="nav-tabs-custom">
                <ul class="nav nav-tabs">
                    <li class="active">
                        <a href="#attribute_info" data-toggle="tab">{% lang global_info = 'Thông tin' %}</a>
                    </li>


                </ul><!-- .nav nav-tabs -->
                <div class="tab-content">
                    <div id="attribute_info" class="tab-pane active">
                        <div class="row">
                            <div class="form-group col-md-12">
                                <label for="attribute_title">{% lang attribute_title = 'Tiêu đề' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                                <input type="text" class="form-control inputSlug" id="attribute_group_title" name="attribute_group_title" placeholder="" value="{{ attribute.getTitle }}">
                            </div>
                        </div><!-- .row -->
                        {% include 'Attribute/listattribute.tpl' %}
                        <div class="form-group">
                            <label>{% lang adminmenu_status = "Trạng thái" %}</label>
                            <div class="radio">
                                <label class="no-padding">
                                    <input type="radio" name="attribute_group_status" value="1"{{ attribute.getStatus or attribute.getStatus is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = "Kích hoạt" %}
                                </label>
                            </div>
                            <div class="radio">
                                <label class="no-padding">
                                    <input type="radio" name="attribute_group_status" value="0"{{ attribute.getStatus is defined and attribute.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = "Vô hiệu hóa" %}
                                </label>
                            </div>
                        </div>
                    </div><!-- #product_content -->  
                </div><!-- .tab-content -->
            </div><!-- .nav-tabs-custom -->
        </div><!-- .box-body -->
	 	<div class="box-footer"></div><!-- .box-footer-->
	</div><!-- .box-info -->
    </form>
</div><!-- .col-md-12 -->
{% endblock body %}
{% block custom_js %}
{% if not product.getId %}
	{% include 'partials/slug.tpl' %}
{% endif %}
{% endblock custom_js %}