<table id="treetable" class="table table-hover">
    <thead>
        <tr>
            <th>&nbsp;</th>
            <th>Is Default</th>
            <th>Name</th>
            <th>SKU</th>
            <th>Default quantity</th>
            <th>User defined</th>
            <th>&nbsp;</th>
        </tr>
    </thead>
    <tbody>
        {% for item in items %}
        <tr>
            <td>drag</td>
            <td><input name="isDefault" class="minimal" type="radio" /></td>
            <td>{{ item.getTitle }}</td>
            <td>{{ item.getSku }}</td>
            <td><input class="form-control" type="text" value="1" /></td>
            <td><input class="minimal" type="checkbox" />
            <td><a href="javascript:void(0);" class="remove-item"><i class="fa fa-trash"></i></a></td>
        </tr>
        {% endfor %}
    </tbody>
</table>
<script type="text/javascript">
$('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
    checkboxClass: 'icheckbox_minimal-blue',
    radioClass: 'iradio_minimal-blue'
});
</script>
