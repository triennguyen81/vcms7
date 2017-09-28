{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-daterangepicker/daterangepicker.css">
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}assets/css/erp.css">
{% endblock %}
{% block header %}{% lang pos_list_header = 'Quản lý cửa hàng' %}{% endblock %}
{% block body %}
<div class="col-lg-12">
    <div class="box box-info">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue text-light-red"></i>
            <h3 class="box-title">{% lang pos_list = 'Danh sách Cửa hàng' %}</h3>
            <div class="pull-right box-tools">
                {% hasperm 'pos/create' %}<a href="{{ MODULE_URL }}create" class="btn btn-primary"><i class="fa fa-plus"></i> {% lang global_btn_create = 'Thêm mới' %}</a>{% endperm %}
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body no-padding">
            {% include 'Pos/list.filter.tpl' %}
            <div class="col-md-12">
                <div id="pos-list" class="nav-tabs-custom">
                    <ul class="nav nav-tabs">
                        <li{{ REQUEST.vs(2)==''?' class="active"' }}>
                            <a{{ REQUEST.vs(2)==''?' data-loaded=true' }} href="{{ MODULE_URL }}tab" data-target="#pos-enable" data-toggle="tab">{% lang pos_enable = 'Đang hoạt động' %} ({{ totalPoss['enable'] }})</a>
                        </li>
                        {% hasperm 'pos/list/disable' %}<li{{ REQUEST.vs(2)=='disable'?' class="active"' }}>
                            <a{{ REQUEST.vs(2)=='disable'?' data-loaded=true' }} href="{{ MODULE_URL }}tab/disable" data-target="#pos-disable" data-toggle="tab">{% lang pos_disable = 'Ngừng hoạt động' %} ({{ totalPoss['disable'] }})</a>
                        </li>{% endperm %}
                        {% hasperm 'pos/list/trash' %}<li{{ REQUEST.vs(2)=='trash'?' class="active"' }}>
                            <a{{ REQUEST.vs(2)=='trash'?' data-loaded=true' }} href="{{ MODULE_URL }}tab/trash" data-target="#pos-trash" data-toggle="tab">{% lang pos_trash = 'Đã xoá' %} ({{ totalPoss['trash'] }})</a>
                        </li>{% endperm %}
                        {% hasperm 'pos/list/all' %}<li{{ REQUEST.vs(2)=='all'?' class="active"' }}>
                            <a{{ REQUEST.vs(2)=='all'?' data-loaded=true' }} href="{{ MODULE_URL}}tab/all" data-target="#pos-all" data-toggle="tab">{% lang pos_all = 'Tất cả' %} ({{ totalPoss['all'] }})</a>
                        </li>{% endperm %}
                    </ul><!-- .nav nav-tabs -->
                    <div class="tab-content">
                        <div id="pos-enable" class="tab-pane{{ REQUEST.vs(2)==''?' active' }}">
                            {% if REQUEST.vs(2) == '' %}{% include 'Pos/list.poss.tpl' %}{% endif %}
                        </div>
                        {% hasperm 'pos/list/disable' %}<div id="pos-disable" class="tab-pane{{ REQUEST.vs(2)=='disable'?' active' }}">
                            {% if REQUEST.vs(2) == 'disable' %}{% include 'Pos/list.poss.tpl' %}{% endif %}
                        </div>{% endperm %}
                        {% hasperm 'pos/list/trash' %}<div id="pos-trash" class="tab-pane{{ REQUEST.vs(2)=='trash'?' active' }}">
                            {% if REQUEST.vs(2) == 'trash' %}{% include 'Pos/list.poss.tpl' %}{% endif %}
                        </div>{% endperm %}
                        {% hasperm 'pos/list/all' %}<div id="pos-all" class="tab-pane{{ REQUEST.vs(2)=='all'?' active' }}">
                            {% if REQUEST.vs(2) == 'all' %}{% include 'Pos/list.poss.tpl' %}{% endif %}
                        </div>{% endperm %}
                    </div><!-- .tab-content -->
                </div><!-- .nav-tabs-custom -->
            </div>
        </div><!-- .box-body -->
    </div><!-- .box -->
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% include 'Pos/list.js.tpl' %}
{% endblock custom_js %}
