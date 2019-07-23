{% extends 'layout.tpl' %}
{% block custom_css %}
{% include 'Menu/menuitem.css.tpl' %}
<style type="text/css">
#article-result, #categories {
    padding: 5px 0;
}
.modal-backdrop { z-index: 1020; }
.modal { z-index: 1030; }

</style>
{% endblock %}
{% block header %}{% lang menu_header = 'Quản lý Menu' %}{% endblock %}
{% block body %}
{% hasperm 'menu/add' 'menu/edit' %}
<div class="col-md-5">
    <div class="nav-tabs-custom">
        <ul class="nav nav-tabs">
            <li class="active"><a href="#choose-menu" data-toggle="tab">{% lang menu_choose_menu = 'Chọn menu để chỉnh sửa' %}</a></li>
            <li><a href="#create-menu" data-toggle="tab">{% lang menu_or_create_new = 'Hoặc tạo menu mới' %}</a></li>
        </ul>
        <div class="tab-content">
            <div class="tab-pane active" id="choose-menu">
                <div class="row">
                    <div class="col-md-12">
                    <form id="frm-choose-menu" name="frmch" role="form" action="{{ MODULE_URL }}choose" method="post">
                        <div class="input-group">
                            <select class="form-control" name="id">
                            {% for menu in menus %}
                                <option value="{{ menu.getId }}"{% if menu.getId == chosenid %} selected{% endif %}>{{ menu.getTitle }} ({{ menu.getKey }})</option>
                            {% endfor %}
                            </select>
                            <span class="input-group-btn">
                                <button type="submit" class="btn btn-primary">{% lang menu_btn_choose = 'Chọn' %}</button>
                            </span>
                        </div>
                    </form>
                    </div>
                </div>
            </div>
            <div class="tab-pane" id="create-menu">
                <div class="row">
                    <div class="col-md-12">
                        <form role="form" class="form-horizontal" action="{{ MODULE_URL }}add" method="post">
                            <div class="input-group">
                                <input placeholder="{% lang menu_new_placeholder = 'Nhập vào tên menu' %}" class="form-control" type="text" name="title" />
                                <span class="input-group-btn">
                                    <button type="submit" class="btn btn-primary">{% lang menu_btn_add = 'Thêm' %}</button>
                                </span>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Default box -->
    <div class="box">
        <div class="box-header with-border">
            <i class="fa fa-plus-circle text-light-blue"></i>
            <h3 class="box-title">
                {% lang menu_create_title = 'Thêm Vào Menu' %}
            </h3>
        </div>
        <div class="box-body">
            <div class="box-group" id="accordion">
                {% include 'Menu/form.customlink.tpl' %}
                {% include 'Menu/form.articles.tpl' %}
                {% include 'Menu/form.categories.tpl' %}
            </div>
        </div>
    </div>
    <!-- /.box -->
</div>
</hasperm>
{% endperm %}
<div class="col-md-7">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang menu_structure = 'Điều Chỉnh Cấu Trúc' %}</h3>
            <div class="pull-right btn-group">
                {% if ADMIN.isRoot %}<button type="button" data-toggle="modal" data-target="#modal-reset" data-objurl="{{ MODULE_URL }}reset&refresh=1&max=30" title="{% lang noedit menu_btn_reset = 'Thiết lập lại vị trí' %}" class="btn btn-default"><i class="fa fa-retweet"></i></button>{% endif %}
                <button class="btn btn-danger btn-delete" data-title="{{ chosenMenu.getTitle }}" data-url="{{ MODULE_URL }}delete/{{ chosenMenu.getId }}" data-toggle="modal" data-target="#modal-confirm" type="button" value="" title="{% lang noedit menu_btn_delete = 'Xoá menu này' %}"><i class="fa fa-remove"></i></button>
            </div>
            {% if chosenMenu.getId %}
            <div class="row">
                <div class="form-group menu-edit">
                    <form role="form" class="form-horizontal" action="{{ MODULE_URL }}edit/{{ chosenMenu.getId }}" method="post">
                    <div class="col-md-8">
                        <div class="input-group">
                            <input class="form-control" type="text" name="title" value="{{ chosenMenu.getTitle }}" />
                            <span class="input-group-btn"><button class="btn btn-success btn-save" type="submit" title="{% lang noedit menu_btn_save = 'Lưu chỉnh sửa cho menu này' %}"><i class="fa fa-save"></i></button></span>
                        </div>
                    </div>
                    <div class="col-md-4"><label class="control-label">({{ chosenMenu.getKey }})</label></div>
                    </form>
                </div>
            </div>
            {% else %}<p>{% lang menu_no_chosen = 'Chưa có menu nào được chọn hay được tạo, Vui lòng chọn menu kế bên để điều chỉnh cấu trúc' %}</p>
            {% endif %}
        </div>
        <!-- /.box-header -->
        <div class="box-body no-padding">
            {% include 'Menu/menu.tpl' %}
        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
    </div>
{% endblock %}
{% block custom_js %}
{% include 'Menu/index.js.tpl' %}
{% endblock custom_js %}
