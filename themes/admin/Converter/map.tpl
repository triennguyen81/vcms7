{% extends 'layout.tpl' %}
{% block header %}
    {% lang converter_header = 'Chuyển đổi dữ liệu' %}
{% endblock %}
{% block body %}
<div class="col-md-12" style="max-width: 400px">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang converter_map_title = 'Map dữ liệu' %}</h3>
        </div>
        <div class="box-body">
            <form action="{{ MODULE_URL }}map/{{ REQUEST.vs(2) }}"  method="post">
                Chọn danh mục dữ liệu nguồn và dữ liệu đích tương ứng.
                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th>{% lang converter_source_data = 'Dữ liệu nguồn' %}</th>
                            <th>{% lang converter_destination_data = 'Dữ liệu đích' %}</th>
                        </tr>
                    </thead>
                    <tbody>
                        {% for source in sources %}
                        <tr>
                            <td>{{ source.title }}</td>
                            <td><select name="maps[{{ source.id }}]">
                                    <option value="0">Bỏ qua</option>
                                    {% for destination in destinations %}
                                    <option value="{{ destination.getId }}"{{ destination.getTitle == source.title?' selected'}}>{{ destination.getTitle }}</option>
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
<script>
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
