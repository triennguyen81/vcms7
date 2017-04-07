<div class="pull-right col-md-4">
    <div class="input-group">
        <select class="form-control selectbox" id="stores_id" name="stores_id">
            <option value="all">Lựa chọn cửa hàng</option>
            {% for key, row in store %}
            <option value="{{ row.getId }}"{% if storeId == row.getId %}selected{% endif %}>{{ row.getName }}</option>
            {% endfor %}
        </select>
    </div>
</div>