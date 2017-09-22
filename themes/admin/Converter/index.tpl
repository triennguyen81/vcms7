{% extends 'layout.tpl' %}
{% block header %}
    {% lang importer_header = "Chuyển đổi dữ liệu" %}
{% endblock %}
{% block body %}
<div class="col-md-12" style="max-width: 400px">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang importer_title = "Chuyển đổi dữ liệu" %}</h3>
        </div>
        <div class="box-body">
            <form action="{{ MODULE_URL }}convert"  method="post">
                Chọn danh sách module cần chuyển đổi dữ liệu.
                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th>{% lang import_source_module = "Module nguồn" %}</th>
                            <th>{% lang import_destination_module = "Module đích" %}</th>
                        </tr>
                    </thead>
                    <tbody>
                        {% for source, destinations in modules %}
                        <tr>
                            <td>{{ source }}</td>
                            <td>
                                <select name="modules[{{ source }}]" class="form-control">
                                    <option value="0">Bỏ qua</option>
                                    {% for destination in destinations %}
                                    <option value="{{ destination }}">{{ destination }}</option>
                                    {% endfor %}
                                </select>
                            </td>
                        </tr>
                        {% endfor %}
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan=3 align=right><button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> Bắt đầu</button></td>
                        </tr>
                    </tfoot>
                </table>
            </form>
        </div>
    </div>
</div>
{% endblock %}
{% block custom_js %}
<script type="text/javascript">
$('#btn-access-table').click(function(){
    var $url = '{{ MODULE_URL }}getcolumns/'+$('#src-table-name').val()+'/'+$('#des-table-name').val();
    $.get($url)
    .done(function(data) {
        $("#columns-container").html(data);
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});
</script>
{% endblock %}
