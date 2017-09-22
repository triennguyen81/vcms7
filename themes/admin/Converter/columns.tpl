<div class="col-md-12">
    Tham khảo hai bảng dữ liệu dưới đây và chọn cột dữ liệu đích tương ứng cho từng cột dữ liệu nguồn.
    Đối với cột mà bạn không muốn chuyển dữ liệu, không cần chọn cột đích. Sau đó bấm nút tiếp tục.
</div>
<form id="frm-columns" action="{{ MODULE_URL }}columns" method="post">
<input type="hidden" name="srcTableName" value="{{ srcTableName }}" />
<input type="hidden" name="desTableName" value="{{ desTableName }}" />
<div class="col-md-6">
    <table class="table dataTable table-responsive table-hover table-striped">
        <thead>
            <tr>
                <th>Tên cột nguồn</th>
                <th>Kiểu dữ liệu</th>
                <th>Chọn cột đích</th>
                <th>Cột sắp xếp</th>
            </tr>
        </thead>
        <tbody>
            {% for column, type in srcColumns %}
            <tr>
                <td>{{ column }}</td>
                <td>{{ type }}</td>
                <td><select class="select2" name="des_columns[]">
                    <option value="0">--Chọn cột đích--</option>
                    {% for sColumn, sType in desColumns %}
                    <option value="{{ sColumn }}">{{ sColumn }}</option>
                    {% endfor %}
                </select></td>
                <td><input type="radio" name="sort" class="minimal"  value="{{ column }}" /></td>
            </tr>
            {% endfor %}
        </tbody>
    </table>
</div>
<div class="col-md-6">
    <table class="table dataTable table-responsive table-hover table-striped">
        <thead>
            <tr>
                <th>Tên cột đích</th>
                <th>Kiểu dữ liệu</th>
            </tr>
        </thead>
        <tbody>
            {% for column, type in desColumns %}
            <tr>
                <td>{{ column }}</td>
                <td>{{ type }}</td>
            </tr>
            {% endfor %}
        </tbody>
    </table>
</div>
<div class="col-md-12">
    <div class="pull-right">
        <button class="btn btn-info">Tiếp tục</button>
    </div>
</div>
</form>
<script type="text/javascript">
initVSSelect();
</script>
