{% if not numCols %}{% set numCols = 3 %}{% endif %}
{% set cssWidth = 12/numCols %}
{% for row in labels %}
{% if not row.isRoot %}
<div class="col-md-{{ cssWidth }}">
    <div class="radio">
        <label>
            <input type="radio" name="{{ fieldName }}" value="{{ row.getId }}" /> {{ row.getTitle }}
        </label>
    </div>
</div>
{% endif %}
{% endfor %}
