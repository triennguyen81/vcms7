<div id="{{ filterId }}-filter" class="filter-container">
    <ul class="check-list">
    {% for row in filterData %}
    <li><input value="{{ row.getId }}" type="checkbox" class="minimal" /> &nbsp; {{ row.getTitle }}</li>
    {% endfor %}
    </ul>
    <div class="pull-right">
        <button class="btn btn-info">Xem</button>
        <button class="btn btn-default">Bỏ qua</button>
    </div>
</div>
