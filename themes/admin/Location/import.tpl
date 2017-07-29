{% extends 'layout.tpl' %}
{% block header %}{% lang location_import_header = "Import Địa danh & Địa điểm" %}{% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang location_import_list = "Địa danh được cập nhật" %}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body no-padding">
            <table class="table table-hover table-striped">
                <tr>
                    <th>ID</th>
                    <th>ID Shipchung</th>
                    <th>Tên địa danh</th>
                </tr>
                {% for areaId, area in importedAreas %}
                <tr>
                    <td>{{ areaId }}</td>
                    <td>{{ area['shipchungId'] }}</td>
                    <td>{{ area['title']  }}</td>
                </tr>
                {% endfor %}
            </table>
        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
</div>
{% endblock %}
{% block custom_js %}
<script type="text/javascript">
$(document).ready(function(){
  setInterval(function(){
    $(location).attr('href', '{{ MODULE_URL }}import/{{ REQUEST.vs(2) }}&quantity={{ REQUEST.get('quantity') }}&refresh=10');
}, {{ REQUEST.get('refresh')*1000 }});
});
</script>
{% endblock %}
