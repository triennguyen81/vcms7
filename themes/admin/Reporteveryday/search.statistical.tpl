<div id="datepicker" class="pull-right col-md-12">
    <div class="pull-right col-md-1">
        <button type="button" class="btn btn-primary btn-search">
        {% lang article_search = 'Lọc' %}
        </button>
    </div>
    <div class="pull-right col-md-4">    
        <div class="input-group">
            <label for="title" class="label_customer">Đến ngày</label>
            <div class="input-group-addon">
                <i class="fa fa-calendar"></i>
            </div>
            <input id="search_to" readonly name="search_to" type="text" class="form-control datepicker" value="{{ filters.to|date('d/m/Y') }}"/>
        </div>
    </div>
    <div class="pull-right col-md-4">
        <div class="input-group">
            <label for="title" class="label_customer">Từ ngày</label>
            <div class="input-group-addon">
                <i class="fa fa-calendar"></i>
            </div>
            <input id="search_from" readonly name="search_from" type="text" class="form-control datepicker" value="{{ filters.from|date('d/m/Y') }}"/>
        </div>
    </div>

    <div class="pull-right col-md-3">
        <div class="input-group">
            <label for="title" class="label_customer">Cửa hàng&nbsp&nbsp</label>
            <select class="form-control" id="stores_id" name="reporteverydays_stores_id">
                <option value="all">Search all</option>
                {% for key, row in list_store %}
                <option value="{{ row.getId }}"{% if storeId == row.getId %}selected{% endif %}>{{ row.getName }}</option>
                {% endfor %}
            </select>
        </div>
    </div>
</div>
