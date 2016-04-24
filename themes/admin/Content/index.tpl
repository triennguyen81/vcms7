{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/datatables/dataTables.bootstrap.css">
<style type="text/css">
.select2-hidden-accessible { position: absolute !important;}
.filter-th {
    position: relative;
}
.filter-container {
    position: absolute;
    display: none;
    top: 30px;
    left: 0px;
    background: #fff;
    border: 1px solid #ddd;
    padding: 10px 15px;
    width: 250px;
    box-shadow: 5px 5px 5px #888;
}
.filter-container .check-list {
    list-style: none;
    padding: 0px;
}
</style>
{% endblock %}
{% block header %}{% lang content_header = "Bài viết" %} {% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang content_list = "Danh sách bài viết" %}</h3>
            <div class="col-md-4 pull-right" id="datepicker">
                <form method="post" action="{{ MODULE_URL }}choosedate">
                <div class="row">
                    <div class="input-group">
                        <div class="input-group-addon">
                            {% lang content_view_from = "Từ" %}
                        </div>
                        <input readonly type="text" name="view_start" class="datepicker form-control" data-date-format='{{ SETTING.s('datetime_forminput_format',"dd/mm/yyyy") }}' placeholder="{{ SETTING.s('datetime_forminput_format',"dd/mm/yyyy") }}" />
                        <div class="input-group-addon">
                            {% lang content_view_to = "Đến" %}
                        </div>
                        <input readonly type="text" name="view_end" class="datepicker form-control" data-date-format='{{ SETTING.s('datetime_forminput_format',"dd/mm/yyyy") }}' placeholder="{{ SETTING.s('datetime_forminput_format',"dd/mm/yyyy") }}" />
                        <span class="input-group-btn">
                            <button type="submit" class="btn btn-info">Xem</button>
                        </span>
                    </div>
                </div>
                </form>
            </div>
            <div class="pull-right">
                <a href="{{ MODULE_URL }}submit" class="btn btn-default"><i class="fa fa-plus"></i></a>
            </div>
        </div>
        <div class="box-body table-responsive no-padding">
            <div class="col-md-12">
                {% include 'partials/paging.tpl' %}
            </div>
            <table class="table table-responsive table-hover table-striped">
                <thead>
                <tr>
                    <th>ID</th>
                    <th class="filter-th"><a class="filter-label" href="javascript:void(0);" data-target="content-type">{% lang content_type = "Loại" %}</a>
                        {% set filterData = dataFilter.getDataFilters('content_type') %}
                        {% set filterId = 'content-type' %}
                        {% include 'partials/filter.column.tpl' %}
                    </th>
                    <th>{% lang content_title = "Tiêu đề" %}</th>
                    <th class="filter-th"><a class="filter-label" href="javascript:void(0);" data-target="project">{% lang content_project = "Dự án" %}</a>
                        {% set filterData = dataFilter.getDataFilters('project') %}
                        {% set filterId = 'project' %}
                        {% include 'partials/filter.column.tpl' %}
                    </th>
                    <th class="filter-th"><a class="filter-label" href="javascript:void(0);" data-target="writer">{% lang content_user = "Người viết" %}</a>
                        {% set filterData = dataFilter.getDataFilters('writer') %}
                        {% set filterId = 'writer' %}
                        {% include 'partials/filter.column.tpl' %}
                    </th>
                    <th style="width: 90px">{% lang content_time = "Thời gian" %}</th>
                </tr>
                </thead>
                <tbody>
                {% for row in contents %}
                <tr>
                    <td>{{ row.getId }}</td>
                    <td>{{ row.getGrade.getTitle }}</td>
                    <td><a data-toggle="modal" data-target="#modal-ajax" href="#" data-url="{{ MODULE_URL }}detail&contentId={{ row.getId }}">{{ row.getTitle }}</a></td>
                    <td>{{ row.getProject.getName }}</td>
                    <td>{{ row.getUser.getFirstName }}</td>
                    <td>{{ row.getTime }}</td>
                </tr>
                {% endfor %}
                </tbody>
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            {% include 'partials/paging.tpl' %}
        </div>
    </div><!-- .box-info -->
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/ajax.model.tpl' %}
{% include 'partials/daterange.picker.tpl' %}
<script type="text/javascript">
$('.filter-label').click(function() {
    var target = $(this).data('target');
    $('#'+target+"-filter").toggle('slow');
});
$(document).mouseup(function (e)
{
    var container = $(".filter-container");

    if (!container.is(e.target) // if the target of the click isn't the container...
        && container.has(e.target).length === 0) // ... nor a descendant of the container
    {
        container.hide();
    }
});
</script>
{% endblock %}
