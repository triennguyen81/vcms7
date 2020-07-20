{% extends 'layout.tpl' %}
{% block header %}{% lang path_index_header = 'Quản lý đường dẫn hệ thống' %} {% endblock %}
{% block custom_css %}
<style>
@media(min-width: 1377px){
    div.btn-padding {
        width: 100%;
        height: 25px;
    }
}
</style>
{% endblock %}
{% block body %}
{% include 'Path/form.tpl' %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang path_current_list = 'Danh sách đường dẫn' %}</h3>
            <div class="col-md-6 pull-right">
                <form method="post" action="{{ MODULE_URL }}search">
                    <div class="input-group">
                    	<input name="keyword" class="form-control" placeholder="{% lang noedit path_search_placeholder = 'Nhập vào đường dẫn cần tìm' %}" value="{{ searchKeyword }}" />
                    	<span class="input-group-btn">
                    		<button class="btn btn-default"><i class="fa fa-search"></i></button>
                    	</span>
                    </div>
                </form>
            </div>
            {% if ADMIN.isRoot %}
            <div class="pull-right">
                <a href="{{ MODULE_URL}}clean" class="btn btn-default"><i class="fa fa-refresh"></i></a>
            </div>
            {% endif %}
        </div>
        <div class="box-body no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                <th style="width: 40px;">{% lang path_id = 'ID' %}</th>
                <th>{% lang path_real %}</th>
                <th>{% lang path_alias %}</th>
                <th style="width: 40px;">{% lang path_type = 'Loại' %}</th>
                <th style="width: 40px;">{% lang path_view = 'Xem' %}</th>
                <th style="width: 40px">{% lang path_delete_action = 'Xoá' %}</th>
            </tr>
            {% if SESSION.get('path_view_type') == 'content' %}
                {% include 'Path/list.content.tpl' %}
            {% else %}
                {% include 'Path/list.redirect.tpl' %}
            {% endif %}
            </table>
        </div>
        <div class="box-footer">
            <a title="{% lang noedit path_view_switch = 'Chuyển đổi kiểu hiển thị theo nội dung hoặc nguồn/đích' %}" href="{{ MODULE_URL }}switchview" class="btn btn-default">
            {% if SESSION.get('path_view_type') == 'content' %}<i class="fa fa-arrows-v"></i>
            {% else %}<i class="fa fa-arrows-h"></i>{% endif %}</a>
            {% include 'partials/paging.tpl' %}
        </div>
    </div>
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/editable.tpl' %}
{% include 'partials/modal.confirm.tpl' %}
{% endblock %}
